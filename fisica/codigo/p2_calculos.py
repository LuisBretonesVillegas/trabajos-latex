#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
P2 — Líneas equipotenciales en un cable coaxial.

Lee datos/p2-constantes.csv, p2-medidas.csv, p2-exterior.csv y p2-campo.csv,
hace los cálculos que pide el guion y escribe:

  secciones/p2-generado.tex   macros con resultados y tablas (las usa el .tex)
  datos/p2-puntos.csv         puntos (x, y) de cada equipotencial    } para las
  datos/p2-ep.csv             V, r, ln r y sus errores por línea     } gráficas
  datos/p2-geometria.csv      centro, radios del hilo y del aro      } de Excel

Las gráficas y ESTIMACION.LINEAL se hacen en Excel (codigo/p2_excel.ps1,
según el Tutorial_Excel) y el script comprueba que coinciden con su cálculo.
Si faltan datos, los huecos salen como \\todo{FALTA: ...} y el documento
compila igualmente.

Uso (desde la carpeta fisica/):
    python codigo/p2_calculos.py              # usa datos/
    python codigo/p2_calculos.py otra/carpeta # usa otra carpeta de datos

Criterios aplicados (ver CRITERIOS.md, apartado P2):
  - r_i = distancia de cada punto al centro del electrodo central; por línea,
    r = media de los r_i y Δr = S/√N (guía, N medidas), sin bajar nunca de la
    sensibilidad de la plantilla;
  - ajuste V = a·ln r + b (r en cm; logaritmo neperiano, como el Tutorial_Excel);
    Δ(ln r) = Δr/r;
  - teoría: V(r) = A + B ln r con B = −(V_hilo − V_aro)/ln(R/a);
  - campo por el método a del guion, E = |V1 − V2|/d: en el interior entre dos
    equipotenciales vecinas; en el exterior entre el aro (V_R) y cada punto
    medido fuera de él, a la distancia d = ρ − R (no se midió con dos puntas);
  - resultados finales: error con 1 cifra significativa y magnitud redondeada
    en la misma posición (redondeo «mitad hacia arriba»).
"""
import math
import subprocess
import sys
from decimal import Decimal, ROUND_HALF_UP
from pathlib import Path

if hasattr(sys.stdout, "reconfigure"):  # consola de Windows (cp1252)
    sys.stdout.reconfigure(encoding="utf-8", errors="replace")

BASE = Path(__file__).resolve().parent.parent
DIR_DATOS = Path(sys.argv[1]).resolve() if len(sys.argv) > 1 else BASE / "datos"
F_CONST = DIR_DATOS / "p2-constantes.csv"
F_MEDIDAS = DIR_DATOS / "p2-medidas.csv"
F_EXT = DIR_DATOS / "p2-exterior.csv"
F_CAMPO = DIR_DATOS / "p2-campo.csv"
F_TEX = BASE / "secciones" / "p2-generado.tex"
F_PUNTOS = BASE / "datos" / "p2-puntos.csv"
F_EP = BASE / "datos" / "p2-ep.csv"
F_GEOM = BASE / "datos" / "p2-geometria.csv"
F_XLSX = BASE / "datos" / "p2-graficas.xlsx"
F_LINEST = BASE / "datos" / "p2-linest.csv"
F_FIG = [BASE / "figuras" / f"p2-{n}.png" for n in ("equipotenciales", "v-r", "v-lnr")]
PS1 = BASE / "codigo" / "p2_excel.ps1"
FALTA = r"\todo{FALTA}"


# ----------------------------------------------------------------- lectura
def leer_csv(ruta):
    """(cabecera, filas) con números como cadenas con punto; admite vacíos."""
    if not ruta.exists():
        return [], []
    lineas = [l.strip() for l in ruta.read_text(encoding="utf-8-sig").splitlines()]
    lineas = [l for l in lineas if l and not l.startswith("#")]
    if not lineas:
        return [], []
    sep = ";" if ";" in lineas[0] else ","
    cab = [c.strip() for c in lineas[0].split(sep)]
    filas = []
    for l in lineas[1:]:
        celdas = [c.strip() for c in l.split(sep)]
        if sep == ";":
            celdas = [c.replace(",", ".") for c in celdas]
        celdas += [""] * (len(cab) - len(celdas))
        if len(celdas) != len(cab):
            sys.exit(f"Fila mal formada en {ruta.name}: «{l}»")
        filas.append(dict(zip(cab, celdas)))
    return cab, filas


def num(s, ruta, campo):
    try:
        return float(s)
    except ValueError:
        sys.exit(f"Valor no numérico en {ruta.name} ({campo}): «{s}»")


# --------------------------------------------------------------- redondeos
def redondear(x, dx):
    """(x, Δx) según la guía: Δx con 1 cifra significativa, x en esa posición."""
    dx = abs(dx)
    if dx == 0 or not math.isfinite(dx):
        raise ValueError(f"Incertidumbre no válida: {dx}")
    e = math.floor(math.log10(dx))
    D = Decimal(repr(dx))
    d = D.quantize(Decimal(1).scaleb(e), ROUND_HALF_UP)
    if d >= Decimal(1).scaleb(e + 1):  # p. ej. 0,096 -> 0,1
        e += 1
        d = D.quantize(Decimal(1).scaleb(e), ROUND_HALF_UP)
    v = Decimal(repr(x)).quantize(Decimal(1).scaleb(e), ROUND_HALF_UP)
    if v == 0:
        v = abs(v)
    return format(v, "f"), format(d, "f")


def cifras(x, n=3):
    """x con n cifras significativas, en notación decimal."""
    if x == 0:
        return "0"
    e = math.floor(math.log10(abs(x)))
    v = Decimal(repr(x)).quantize(Decimal(1).scaleb(e - n + 1), ROUND_HALF_UP)
    return format(v, "f")


def qty(x, dx, unidad):
    v, d = redondear(x, dx)
    return rf"\qty{{{v} \pm {d}}}{{{unidad}}}"


def pm(x, dx):
    """«v ± d» para una celda S de siunitx."""
    v, d = redondear(x, dx)
    return f"{v} \\pm {d}"


def increl(x, dx):
    v, d = redondear(x, dx)
    return rf"\qty{{{cifras(100 * float(d) / abs(float(v)), 2)}}}{{\percent}}"


def clasifica(er):
    if er < 1:
        return "medida muy exacta"
    if er < 3:
        return "medida aceptable"
    return "medida no aceptable"


def compara(x1, dx1, x2, dx2):
    """Compatibles si |x1 − x2| no supera la suma de incertidumbres."""
    return "compatibles" if abs(x1 - x2) <= dx1 + dx2 else "no compatibles"


# ------------------------------------------------------------ macros / salida
MACROS = [
    # datos de la sesión
    "DatDeltaV", "DatDeltaX", "DatCentro", "DatRadioHilo", "DatRadioAro",
    "DatVhilo", "DatVaro", "DatPuntoExt", "DatDExt", "NumLineas",
    "NumPuntos",
    # tablas
    "TablaEP", "TablaCampo", "TablaExterior",
    # regresión V = a ln r + b
    "RegA", "RegDA", "RegB", "RegDB", "RegRdos",
    "BExp", "AExp", "IRBExp", "BTeo", "EAB", "ERB", "ClasB", "CompB",
    "VajHilo", "VajAro", "CompVHilo", "CompVAro",
    # campo
    "EExt", "IRExt", "VExtMax", "CompExt", "EIntAro", "PctExt",
]


def escribir_tex(m, hay):
    lineas = [
        "% ARCHIVO GENERADO por codigo/p2_calculos.py — NO EDITAR A MANO.",
        "% Cambia los datos en datos/p2-*.csv y vuelve a ejecutar el script.",
        r"\newif\ifPdosAjuste", r"\PdosAjuste" + ("true" if hay else "false"),
    ]
    for n in MACROS:
        lineas.append(rf"\newcommand{{\{n}}}{{{m[n]}}}")
    F_TEX.parent.mkdir(parents=True, exist_ok=True)
    F_TEX.write_text("\n".join(lineas) + "\n", encoding="utf-8")


def regresion(xs, ys):
    """Mínimos cuadrados con los mismos a, Δa, b, Δb y R² que ESTIMACION.LINEAL."""
    N = len(xs)
    xm, ym = sum(xs) / N, sum(ys) / N
    Sxx = sum((x - xm) ** 2 for x in xs)
    a = sum((x - xm) * (y - ym) for x, y in zip(xs, ys)) / Sxx
    b = ym - a * xm
    SSres = sum((y - (a * x + b)) ** 2 for x, y in zip(xs, ys))
    SStot = sum((y - ym) ** 2 for y in ys)
    s = math.sqrt(SSres / (N - 2)) if N > 2 else 0.0
    da = s / math.sqrt(Sxx) or 1e-12
    db = s * math.sqrt(sum(x ** 2 for x in xs) / (N * Sxx)) or 1e-12
    R2 = 1 - SSres / SStot if SStot else 1.0
    return a, da, b, db, R2


def graficas_excel(ajuste):
    """Construye las gráficas en Excel y comprueba ESTIMACION.LINEAL."""
    r = subprocess.run(
        ["powershell", "-NoProfile", "-ExecutionPolicy", "Bypass",
         "-File", str(PS1), "-Base", str(BASE)],
        capture_output=True, text=True, encoding="utf-8", errors="replace")
    if r.returncode != 0 or not all(f.exists() for f in F_FIG):
        print("ERROR al generar las gráficas en Excel:\n" + r.stdout + r.stderr)
        print("¿Está el libro datos/p2-graficas.xlsx abierto en Excel? Ciérralo y repite.")
        sys.exit(1)
    print(r.stdout.strip())
    _, filas = leer_csv(F_LINEST)
    ex = {c: float(filas[0][c]) for c in ("a", "da", "b", "db", "R2")}
    for nombre, mio in zip(("a", "da", "b", "db", "R2"), ajuste):
        if abs(ex[nombre] - mio) > 1e-9 * max(1.0, abs(mio)):
            sys.exit(f"ESTIMACION.LINEAL de Excel no coincide en {nombre}: "
                     f"Excel {ex[nombre]} / script {mio}")
    print("  ESTIMACION.LINEAL de Excel coincide con el cálculo del script.")


def borrar(*rutas):
    for f in rutas:
        if f.exists():
            f.unlink()


# -------------------------------------------------------------------- main
def main():
    m = {n: FALTA for n in MACROS}

    # ---- constantes
    _, filas = leer_csv(F_CONST)
    k = {f["clave"]: f["valor"] for f in filas if f.get("clave")}
    c = {n: num(v, F_CONST, n) for n, v in k.items() if v}

    # Estos datos van dentro de fórmulas: si faltan, un FALTA corto (no se parte)
    def dat(clave, unidad):
        return rf"\qty{{{k[clave]}}}{{{unidad}}}" if clave in c else FALTA

    m["DatDeltaV"] = dat("dV_V", r"\volt")
    m["DatDeltaX"] = dat("dx_cm", r"\centi\metre")
    m["DatVhilo"] = (qty(c["Vhilo_V"], c["dV_V"], r"\volt")
                     if {"Vhilo_V", "dV_V"} <= c.keys() else FALTA)
    m["DatVaro"] = (qty(c["Varo_V"], c["dV_V"], r"\volt")
                    if {"Varo_V", "dV_V"} <= c.keys() else FALTA)
    if {"xc_cm", "yc_cm"} <= c.keys():
        m["DatCentro"] = rf"$(\num{{{k['xc_cm']}}}, \num{{{k['yc_cm']}}})$~\si{{\centi\metre}}"
    else:
        m["DatCentro"] = r"\todo{FALTA: centro del electrodo central}"
    geom = {"Dhilo_cm", "Daro_cm", "dx_cm"} <= c.keys()
    if geom:
        a_h, R_a, dlen = c["Dhilo_cm"] / 2, c["Daro_cm"] / 2, c["dx_cm"] / 2
        m["DatRadioHilo"] = qty(a_h, dlen, r"\centi\metre")
        m["DatRadioAro"] = qty(R_a, dlen, r"\centi\metre")
    else:
        m["DatRadioHilo"] = m["DatRadioAro"] = FALTA

    # ---- equipotenciales: radio medio de cada línea
    cab, filas = leer_csv(F_MEDIDAS)
    if filas and not {"V_V", "x_cm", "y_cm"} <= set(cab):
        sys.exit(f"{F_MEDIDAS.name} debe tener las columnas V_V, x_cm, y_cm")
    filas = [f for f in filas if f["V_V"] and f["x_cm"] and f["y_cm"]]
    centro = {"xc_cm", "yc_cm", "dx_cm"} <= c.keys()
    lineas = {}                       # V -> lista de (x, y, r)
    if centro:
        for f in filas:
            V = num(f["V_V"], F_MEDIDAS, "V_V")
            x, y = num(f["x_cm"], F_MEDIDAS, "x_cm"), num(f["y_cm"], F_MEDIDAS, "y_cm")
            lineas.setdefault(V, []).append((x, y, math.hypot(x - c["xc_cm"], y - c["yc_cm"])))
    ep = []                           # (V, N, r, Δr, ln r, Δln r, ¿por sensibilidad?)
    for V in sorted(lineas):
        rs = [p[2] for p in lineas[V]]
        N = len(rs)
        r = sum(rs) / N
        S = math.sqrt(sum((ri - r) ** 2 for ri in rs) / (N - 1)) if N > 1 else 0.0
        dr_est = S / math.sqrt(N)
        dr = max(dr_est, c["dx_cm"])
        ep.append((V, N, r, dr, math.log(r), dr / r, dr_est < c["dx_cm"]))
    m["NumLineas"] = str(len(ep)) if ep else FALTA
    m["NumPuntos"] = str(sum(e[1] for e in ep)) if ep else FALTA

    if ep and "dV_V" in c:
        filas_t = []
        for V, N, r, dr, lr, dlr, sens in ep:
            marca = r"\textsuperscript{*}" if sens else ""
            filas_t.append(rf"{V:g} & {N} & {pm(r, dr)} & {marca} & {pm(lr, dlr)} \\")
        m["TablaEP"] = (
            r"\begin{tabular}{S[table-format=2] c S[table-format=1.1(1)]@{}l S[table-format=-1.2(2)]}\toprule "
            r"{$V$ (\si{\volt})} & {$N$} & {$r$ (\si{\centi\metre})} & & {$\ln r$} \\ \midrule "
            + " ".join(filas_t) + r" \bottomrule\end{tabular}")
    else:
        m["TablaEP"] = r"\todo{FALTA: puntos de las equipotenciales (datos/p2-medidas.csv)}"

    # ---- ajuste V = a ln r + b
    hay = len(ep) >= 3 and "dV_V" in c
    ajuste = None
    if hay:
        xs, ys = [e[4] for e in ep], [e[0] for e in ep]
        a, da, b, db, R2 = ajuste = regresion(xs, ys)
        va, vda = redondear(a, da)
        vb, vdb = redondear(b, db)
        m["RegA"], m["RegDA"] = rf"\num{{{va}}}", rf"\num{{{vda}}}"
        m["RegB"], m["RegDB"] = rf"\num{{{vb}}}", rf"\num{{{vdb}}}"
        m["RegRdos"] = rf"\num{{{R2:.4f}}}"
        m["BExp"] = qty(a, da, r"\volt")
        m["AExp"] = qty(b, db, r"\volt")
        m["IRBExp"] = increl(a, da)
        if geom and {"Vhilo_V", "Varo_V"} <= c.keys():
            dV = c["dV_V"]
            L = math.log(R_a / a_h)
            dU = c["Vhilo_V"] - c["Varo_V"]
            B = -dU / L
            dB = 2 * dV / L + abs(dU) / L ** 2 * (dlen / R_a + dlen / a_h)
            m["BTeo"] = qty(B, dB, r"\volt")
            ea = abs(a - B)
            er = ea / abs(B) * 100
            m["EAB"] = rf"\qty{{{cifras(ea, 2)}}}{{\volt}}"
            m["ERB"] = rf"\qty{{{er:.1f}}}{{\percent}}"
            m["ClasB"] = clasifica(er)
            m["CompB"] = compara(a, da, B, dB)
            # la recta extrapolada a r = a (hilo) y r = R (aro)
            for nombre, rr, Vmed in (("Hilo", a_h, c["Vhilo_V"]), ("Aro", R_a, c["Varo_V"])):
                Vaj = a * math.log(rr) + b
                dVaj = da * abs(math.log(rr)) + db + abs(a) * dlen / rr
                m["Vaj" + nombre] = qty(Vaj, dVaj, r"\volt")
                m["CompV" + nombre] = compara(Vaj, dVaj, Vmed, dV)

        # ---- campo en puntos interiores (método a) frente al ajuste y la teoría
        _, filas_c = leer_csv(F_CAMPO)
        radios = {e[0]: e for e in ep}
        filas_t = []
        for f in filas_c:
            V1, V2 = num(f["V1_V"], F_CAMPO, "V1_V"), num(f["V2_V"], F_CAMPO, "V2_V")
            if V1 not in radios or V2 not in radios:
                filas_t.append(rf"\multicolumn{{6}}{{l}}{{\todo{{FALTA: no hay línea de {V1:g} o {V2:g} V}}}} \\")
                continue
            r1, dr1 = radios[V1][2], radios[V1][3]
            r2, dr2 = radios[V2][2], radios[V2][3]
            d, dd = abs(r2 - r1), dr1 + dr2
            rm, drm = (r1 + r2) / 2, (dr1 + dr2) / 2
            Ea = abs(V1 - V2) / d * 100                                   # V/m
            dEa = (2 * c["dV_V"] / d + abs(V1 - V2) * dd / d ** 2) * 100
            Eaj = abs(a) / rm * 100
            dEaj = (da / rm + abs(a) * drm / rm ** 2) * 100
            celdas = [rf"{V1:g}--{V2:g}", pm(rm, drm), pm(Ea, dEa), pm(Eaj, dEaj)]
            if m["BTeo"] != FALTA:
                Et = abs(B) / rm * 100
                er = abs(Ea - Et) / Et * 100
                celdas += [cifras(Et, 3), rf"\num{{{er:.1f}}}"]
            else:
                celdas += [FALTA, FALTA]
            filas_t.append(" & ".join(celdas) + r" \\")
        if filas_t:
            m["TablaCampo"] = (
                r"\begin{tabular}{c S[table-format=1.1(1)] S[table-format=3(3)] "
                r"S[table-format=3(3)] S[table-format=3] S[table-format=2.1]}\toprule "
                r"{Entre EP (\si{\volt})} &{$r$ (\si{\centi\metre})} & "
                r"{$E_a$ (\si{\volt\per\metre})} & {$E_{\text{aj}}$ (\si{\volt\per\metre})} & "
                r"{$E_{\text{teó}}$ (\si{\volt\per\metre})} & {$ER$ (\si{\percent})} \\ \midrule "
                + " ".join(filas_t) + r" \bottomrule\end{tabular}")

    # ---- exterior: método a entre el aro (V_R) y cada punto, d = ρ − R
    _, filas_e = leer_csv(F_EXT)
    filas_e = [f for f in filas_e if f["V_V"]]
    if filas_e and "dV_V" in c and geom and centro and "Varo_V" in c:
        dV = c["dV_V"]
        filas_t, ext = [], []
        for f in filas_e:
            x, y = num(f["x_cm"], F_EXT, "x_cm"), num(f["y_cm"], F_EXT, "y_cm")
            V = num(f["V_V"], F_EXT, "V_V")
            ux, uy = x - c["xc_cm"], y - c["yc_cm"]
            rho = math.hypot(ux, uy)
            d = rho - R_a
            # Δd = Δρ + ΔR: el punto y el centro con Δx cada uno; ΔR = Δx/2
            dd = 2 * (abs(ux) + abs(uy)) / rho * c["dx_cm"] + dlen
            U = abs(V - c["Varo_V"])
            E = U / d * 100                                              # V/m
            dE = (2 * dV / d + U * dd / d ** 2) * 100
            ext.append((V, x, y, d, dd, E, dE))
            filas_t.append(rf"({f['x_cm']}, {f['y_cm']}) & {f['V_V']} & "
                           rf"{pm(d, dd)} & {pm(E, dE)} \\")
        m["VExtMax"] = rf"\qty{{{max(abs(e[0]) for e in ext):g}}}{{\volt}}"
        m["TablaExterior"] = (
            r"\begin{tabular}{c S[table-format=1.2] S[table-format=1.1(1)] "
            r"S[table-format=1(1)]}\toprule "
            r"{$(x, y)$ (\si{\centi\metre})} & {$V$ (\si{\volt})} & "
            r"{$d$ (\si{\centi\metre})} & {$E$ (\si{\volt\per\metre})} \\ \midrule "
            + " ".join(filas_t) + r" \bottomrule\end{tabular}")
        # se informa el punto de mayor potencial: el caso más desfavorable
        V, x, y, d, dd, E, dE = max(ext, key=lambda e: abs(e[0]))
        m["DatPuntoExt"] = rf"$(\num{{{x:g}}}, \num{{{y:g}}})$~\si{{\centi\metre}}"
        m["DatDExt"] = qty(d, dd, r"\centi\metre")
        m["EExt"] = qty(E, dE, r"\volt\per\metre")
        m["IRExt"] = increl(E, dE) if E else r"—"
        m["CompExt"] = "compatible" if E <= dE else "no compatible"
        if ajuste:
            Ein = abs(ajuste[0]) / R_a * 100
            m["EIntAro"] = rf"\qty{{{cifras(Ein, 2)}}}{{\volt\per\metre}}"
            m["PctExt"] = rf"\qty{{{E / Ein * 100:.0f}}}{{\percent}}"
    else:
        m["TablaExterior"] = r"\todo{FALTA: potenciales exteriores (datos/p2-exterior.csv)}"

    escribir_tex(m, hay)

    # ---- datos para Excel
    salidas = [F_PUNTOS, F_EP, F_GEOM]
    if not (hay and geom):
        borrar(*salidas, F_XLSX, F_LINEST, *F_FIG)
        print(f"Sin datos completos: generado {F_TEX.relative_to(BASE)} con marcadores FALTA.")
        return
    with F_PUNTOS.open("w", encoding="utf-8", newline="\n") as f:
        f.write("V,x,y\n")
        for V in sorted(lineas):
            for x, y, _ in lineas[V]:
                f.write(f"{V!r},{x!r},{y!r}\n")
    with F_EP.open("w", encoding="utf-8", newline="\n") as f:
        f.write("V,dV,r,dr,lnr,dlnr\n")
        for V, N, r, dr, lr, dlr, _ in ep:
            f.write(f"{V!r},{c['dV_V']!r},{r!r},{dr!r},{lr!r},{dlr!r}\n")
    with F_GEOM.open("w", encoding="utf-8", newline="\n") as f:
        f.write("xc,yc,a,R\n")
        f.write(f"{c['xc_cm']!r},{c['yc_cm']!r},{a_h!r},{R_a!r}\n")
    print(f"Generado {F_TEX.relative_to(BASE)} y los CSV de las gráficas")
    graficas_excel(ajuste)
    a, da, b, db, R2 = ajuste
    print(f"  V = a ln r + b:  a = ({' ± '.join(redondear(a, da))}) V   "
          f"b = ({' ± '.join(redondear(b, db))}) V   R² = {R2:.4f}")
    if m["BTeo"] != FALTA:
        print(f"  B teórica = {m['BTeo']}   ER = {m['ERB']}")


if __name__ == "__main__":
    main()
