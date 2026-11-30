#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
P7 — Parámetros de un generador real de voltaje.

Lee las medidas de datos/p7-medidas.csv y datos/p7-constantes.csv, hace todos
los cálculos que pide el guion y escribe:

  secciones/p7-generado.tex   macros con resultados y tablas (las usa el .tex)
  datos/p7-procesados.csv     columnas para las gráficas de pgfplots

Si los CSV aún no tienen datos, genera marcadores \\todo{FALTA: ...} para que
el documento compile igualmente.

Uso (desde la carpeta fisica/):
    python codigo/p7_calculos.py              # usa datos/
    python codigo/p7_calculos.py otra/carpeta # usa otra carpeta de datos

Los CSV admiten separador «,» (con punto decimal) o «;» (con coma decimal,
como los exporta Excel en español). Las líneas que empiezan por # se ignoran.

Criterios aplicados (ver CRITERIOS.md):
  - resultados finales: error con 1 cifra significativa, magnitud redondeada
    en la misma posición (redondeo «mitad hacia arriba»);
  - error de r en el Método 1 = varianza muestral de los r_i (lo pide el guion);
  - regresión por mínimos cuadrados con los mismos Δa, Δb y R² que da Excel
    (ESTIMACION.LINEAL).
"""
import math
import sys
from decimal import Decimal, ROUND_HALF_UP
from pathlib import Path

if hasattr(sys.stdout, "reconfigure"):  # consola de Windows (cp1252)
    sys.stdout.reconfigure(encoding="utf-8", errors="replace")

BASE = Path(__file__).resolve().parent.parent
DIR_DATOS = Path(sys.argv[1]).resolve() if len(sys.argv) > 1 else BASE / "datos"
F_MEDIDAS = DIR_DATOS / "p7-medidas.csv"
F_CONST = DIR_DATOS / "p7-constantes.csv"
F_TEX = BASE / "secciones" / "p7-generado.tex"
F_CSV = BASE / "datos" / "p7-procesados.csv"
# Generados por codigo/p7_excel.ps1 (gráficas en Excel, según el Tutorial_Excel)
F_XLSX = BASE / "datos" / "p7-graficas.xlsx"
F_LINEST = BASE / "datos" / "p7-linest.csv"
F_FIG = [BASE / "figuras" / "p7-regresion.png", BASE / "figuras" / "p7-potencia.png"]
PS1 = BASE / "codigo" / "p7_excel.ps1"


def graficas_excel(a, da, b, db, R2):
    """Construye las gráficas en Excel y comprueba ESTIMACION.LINEAL."""
    import subprocess
    r = subprocess.run(
        ["powershell", "-NoProfile", "-ExecutionPolicy", "Bypass",
         "-File", str(PS1), "-Base", str(BASE)],
        capture_output=True, text=True, encoding="utf-8", errors="replace")
    if r.returncode != 0 or not all(f.exists() for f in F_FIG):
        print("ERROR al generar las gráficas en Excel:\n" + r.stdout + r.stderr)
        print("¿Está el libro datos/p7-graficas.xlsx abierto en Excel? Ciérralo y repite.")
        sys.exit(1)
    print(r.stdout.strip())
    _, filas = leer_csv(F_LINEST)
    ex = {k: float(v) for k, v in filas[0].items()}
    for nombre, mio in (("a", a), ("da", da), ("b", b), ("db", db), ("R2", R2)):
        if abs(ex[nombre] - mio) > 1e-9 * max(1.0, abs(mio)):
            sys.exit(f"ESTIMACION.LINEAL de Excel no coincide en {nombre}: "
                     f"Excel {ex[nombre]} / script {mio}")
    print("  ESTIMACION.LINEAL de Excel coincide con el cálculo del script (a, Δa, b, Δb, R²).")


# ----------------------------------------------------------------- lectura
def leer_csv(ruta):
    """Devuelve (cabecera, filas) con los números como cadenas con punto."""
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
        if len(celdas) != len(cab) or any(c == "" for c in celdas):
            sys.exit(f"Fila mal formada en {ruta.name}: «{l}»")
        filas.append(dict(zip(cab, celdas)))
    return cab, filas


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


def cifras(x, n=4):
    """x con n cifras significativas, en notación decimal."""
    if x == 0:
        return "0"
    e = math.floor(math.log10(abs(x)))
    v = Decimal(repr(x)).quantize(Decimal(1).scaleb(e - n + 1), ROUND_HALF_UP)
    return format(v, "f")


def qty(x, dx, unidad):
    v, d = redondear(x, dx)
    return rf"\qty{{{v} \pm {d}}}{{{unidad}}}"


def increl(x, dx):
    """Incertidumbre relativa Δx/|x| en %, con los valores ya redondeados
    (como el ejemplo de la guía: 0,20/9,79 = 2,0 %)."""
    v, d = redondear(x, dx)
    return rf"\qty{{{cifras(100 * float(d) / abs(float(v)), 2)}}}{{\percent}}"


def decimales(s):
    return len(s.split(".")[1]) if "." in s else 0


def dec_columna(valores, n=3):
    """Decimales para que el menor valor (en módulo) tenga n cifras."""
    no_nulos = [abs(v) for v in valores if v != 0]
    if not no_nulos:
        return 0
    d = n - 1 - math.floor(math.log10(min(no_nulos)))
    return max(0, min(d, 4))


def col(valores, dec=None):
    """Formatea una columna con los mismos decimales y su table-format."""
    if dec is None:
        dec = dec_columna(valores)
    cads = [str(Decimal(repr(v)).quantize(Decimal(1).scaleb(-dec), ROUND_HALF_UP))
            for v in valores]
    neg = "-" if any(c.startswith("-") for c in cads) else ""
    ent = max(len(c.lstrip("-").split(".")[0]) for c in cads)
    fmt = f"{neg}{ent}.{dec}" if dec else f"{neg}{ent}"
    return cads, fmt


def clasifica(er):
    if er < 1:
        return "medida muy exacta"
    if er < 3:
        return "medida aceptable"
    return "medida no aceptable"


# ------------------------------------------------------------ macros / salida
MACROS = [
    # datos directos
    "NumMedidas", "DatVzero", "DatDeltaI", "DatDeltaV",
    # tablas
    "TablaMetodoUno", "TablaPotencia",
    # método 1
    "RUnoMedia", "RUnoVarianza", "VzeroUno", "RUno", "IRVzeroUno", "IRRUno",
    # regresión
    "RegA", "RegDA", "RegB", "RegDB", "RegRdos", "RegEcuacion",
    "RegAraw", "RegBraw", "IMin", "IMax",
    # método 2
    "VzeroDos", "RDos", "IRVzeroDos", "IRRDos",
    # comparación (cuestión 1)
    "EAVzero", "ERVzero", "ClasVzero", "CompVzero",
    "EAR", "ERR", "ClasR", "CompR",
    # cuestión 2
    "TextoRv",
    # cuestión 3
    "Isc",
    # potencia (cuestión 4)
    "PMaxExp", "XMaxExp", "ERXMax", "PMaxTeo", "ERPMax",
    "CurvaVzero", "CurvaR", "XMin", "XMax", "EscalaX",
]


def escribir_tex(macros, hay_datos):
    lineas = [
        "% ARCHIVO GENERADO por codigo/p7_calculos.py — NO EDITAR A MANO.",
        "% Cambia los datos en datos/*.csv y vuelve a ejecutar el script.",
        r"\newif\ifPsieteDatos",
        r"\PsieteDatos" + ("true" if hay_datos else "false"),
    ]
    for nombre in MACROS:
        lineas.append(rf"\newcommand{{\{nombre}}}{{{macros[nombre]}}}")
    F_TEX.parent.mkdir(parents=True, exist_ok=True)
    F_TEX.write_text("\n".join(lineas) + "\n", encoding="utf-8")


def sin_datos(motivo):
    largo = (r"\parbox{\linewidth}{\centering\todo{FALTA: datos de laboratorio "
             r"(rellena datos/*.csv y ejecuta codigo/p7\_calculos.py)}}")
    macros = {n: r"\todo{FALTA}" for n in MACROS}
    macros["TablaMetodoUno"] = macros["TablaPotencia"] = largo
    for n in ("RegAraw", "RegBraw", "IMin", "IMax", "CurvaVzero", "CurvaR",
              "XMin", "XMax"):
        macros[n] = "1"
    macros["EscalaX"] = "normal"
    escribir_tex(macros, False)
    for f in [F_CSV, F_XLSX, F_LINEST, *F_FIG]:  # nada de una ejecución anterior
        if f.exists():
            f.unlink()
    print(f"Sin datos ({motivo}): generado {F_TEX.relative_to(BASE)} con marcadores FALTA.")


# -------------------------------------------------------------------- main
def main():
    _, const = leer_csv(F_CONST)
    cab, filas = leer_csv(F_MEDIDAS)
    if not const:
        return sin_datos(f"{F_CONST.name} vacío")
    if len(filas) < 3:
        return sin_datos(f"{F_MEDIDAS.name} con menos de 3 filas")
    for c in ("I_mA", "V_V"):
        if c not in cab:
            sys.exit(f"{F_MEDIDAS.name} debe tener las columnas I_mA y V_V")

    k = const[0]
    V0, dV0, dI, dV = (float(k[c]) for c in ("V0_V", "dV0_V", "dI_mA", "dV_V"))
    Is = [float(f["I_mA"]) for f in filas]
    Vs = [float(f["V_V"]) for f in filas]
    sI = [f["I_mA"] for f in filas]
    sV = [f["V_V"] for f in filas]
    N = len(Is)
    if any(i <= 0 for i in Is):
        sys.exit("Todas las intensidades deben ser > 0 (el circuito abierto va en V0_V).")

    m = {}
    m["NumMedidas"] = str(N)
    m["DatVzero"] = qty(V0, dV0, r"\volt")
    m["DatDeltaI"] = rf"\qty{{{k['dI_mA']}}}{{\milli\ampere}}"
    m["DatDeltaV"] = rf"\qty{{{k['dV_V']}}}{{\volt}}"

    # ---- Método 1 ----
    caida = [V0 - v for v in Vs]                       # V0 - V   (V)
    ri = [c / (i / 1000) for c, i in zip(caida, Is)]   # Ω
    Ri = [v / (i / 1000) for v, i in zip(Vs, Is)]      # Ω
    rmed = sum(ri) / N
    var = sum((r - rmed) ** 2 for r in ri) / (N - 1)   # varianza muestral (Ω²)
    m["RUnoMedia"] = rf"\qty{{{cifras(rmed)}}}{{\ohm}}"
    m["RUnoVarianza"] = rf"\qty{{{cifras(var, 3)}}}{{\ohm\squared}}"
    m["VzeroUno"] = qty(V0, dV0, r"\volt")
    m["RUno"] = qty(rmed, var, r"\ohm")
    m["IRVzeroUno"], m["IRRUno"] = increl(V0, dV0), increl(rmed, var)

    dec_V = max(decimales(s) for s in sV)
    c_caida, f_caida = col(caida, dec_V)
    c_ri, f_ri = col(ri)
    c_Ri, f_Ri = col(Ri)
    _, f_I = col(Is, max(decimales(s) for s in sI))
    _, f_V = col(Vs, dec_V)
    filas_t1 = [rf"{n + 1} & {sI[n]} & {sV[n]} & {c_caida[n]} & {c_ri[n]} & {c_Ri[n]} \\"
                for n in range(N)]
    m["TablaMetodoUno"] = (
        r"\begin{tabular}{c S[table-format=" + f_I + "] S[table-format=" + f_V
        + "] S[table-format=" + f_caida + "] S[table-format=" + f_ri
        + "] S[table-format=" + f_Ri + r"]}\toprule "
        r"$i$ & {$I$ (\si{\milli\ampere})} & {$V$ (\si{\volt})} & "
        r"{$V_0-V$ (\si{\volt})} & {$r_i$ (\si{\ohm})} & {$R_i$ (\si{\ohm})} \\ \midrule "
        + " ".join(filas_t1) + r" \bottomrule\end{tabular}"
    )

    # ---- Método 2: regresión V = a I + b  (I en mA -> a en V/mA = kΩ) ----
    xm, ym = sum(Is) / N, sum(Vs) / N
    Sxx = sum((x - xm) ** 2 for x in Is)
    Sxy = sum((x - xm) * (y - ym) for x, y in zip(Is, Vs))
    a = Sxy / Sxx
    b = ym - a * xm
    res = [y - (a * x + b) for x, y in zip(Is, Vs)]
    SSres = sum(e ** 2 for e in res)
    SStot = sum((y - ym) ** 2 for y in Vs)
    s = math.sqrt(SSres / (N - 2)) if N > 2 else 0.0
    da = s / math.sqrt(Sxx)
    db = s * math.sqrt(sum(x ** 2 for x in Is) / (N * Sxx))
    R2 = 1 - SSres / SStot if SStot else 1.0
    if da == 0 or db == 0:
        da = da or 1e-12
        db = db or 1e-12

    va, vda = redondear(a, da)
    vb, vdb = redondear(b, db)
    m["RegA"], m["RegDA"] = rf"\num{{{va}}}", rf"\num{{{vda}}}"
    m["RegB"], m["RegDB"] = rf"\num{{{vb}}}", rf"\num{{{vdb}}}"
    m["RegRdos"] = rf"\num{{{R2:.4f}}}"
    m["RegEcuacion"] = rf"\num{{{va}}}\,I + \num{{{vb}}}"
    m["RegAraw"], m["RegBraw"] = repr(a), repr(b)
    m["IMin"], m["IMax"] = repr(min(Is)), repr(max(Is))

    r2, dr2 = -a * 1000, da * 1000                     # Ω
    m["VzeroDos"] = qty(b, db, r"\volt")
    m["RDos"] = qty(r2, dr2, r"\ohm")
    m["IRVzeroDos"], m["IRRDos"] = increl(b, db), increl(r2, dr2)

    # ---- Cuestión 1: comparación (referencia: Método 2) ----
    def comparar(x1, dx1, x2, dx2, unidad):
        ea = abs(x1 - x2)
        er = ea / abs(x2) * 100
        compatible = ea <= dx1 + dx2
        txt = ("los dos valores son compatibles: su diferencia "
               if compatible else "los dos valores no son compatibles: su diferencia ")
        txt += rf"(\qty{{{cifras(ea, 2)}}}{{{unidad}}}) "
        txt += ("no supera" if compatible else "supera")
        txt += rf" la suma de sus incertidumbres (\qty{{{cifras(dx1 + dx2, 2)}}}{{{unidad}}})"
        return (rf"\qty{{{cifras(ea, 2)}}}{{{unidad}}}", rf"\qty{{{er:.1f}}}{{\percent}}",
                clasifica(er), txt)

    m["EAVzero"], m["ERVzero"], m["ClasVzero"], m["CompVzero"] = comparar(
        V0, dV0, b, db, r"\volt")
    m["EAR"], m["ERR"], m["ClasR"], m["CompR"] = comparar(rmed, var, r2, dr2, r"\ohm")

    # ---- Cuestión 2: Rv = r·Vab / (V0 − Vab) ----
    Vab, dVab = V0, dV0
    dif, ddif = b - Vab, db + dVab
    if dif < -ddif:
        m["TextoRv"] = (
            rf"Aquí, sin embargo, $V_0 - V_{{ab}} = \qty{{{cifras(dif, 2)}}}{{\volt}}$: "
            r"la tensión medida en circuito abierto es \emph{mayor} que la f.e.m. "
            r"del ajuste, y la diferencia supera su incertidumbre "
            rf"(\qty{{{cifras(ddif, 2)}}}{{\volt}}). Según la expresión anterior "
            r"debería ser $V_{ab} \le V_0$, así que sustituir daría una $R_V$ "
            r"negativa, sin sentido físico: con estos datos no se puede determinar "
            r"$R_V$. La discrepancia no se debe al voltímetro, sino a algún efecto "
            r"sistemático que el modelo lineal no recoge (por ejemplo, que la "
            r"f.e.m.\ del generador varíe entre la medida en abierto y la serie "
            r"en carga, o que la característica no sea exactamente lineal a "
            r"corrientes bajas). Lo único que se puede afirmar es que "
            r"$R_V \gg r$: su efecto sobre $V_{ab}$ queda por debajo de esa "
            r"discrepancia."
        )
    elif dif <= ddif:
        cota = r2 * Vab / (abs(dif) + ddif)
        m["TextoRv"] = (
            rf"La diferencia $V_0 - V_{{ab}} = \qty{{{cifras(dif, 2)}}}{{\volt}}$ "
            rf"es menor que su incertidumbre (\qty{{{cifras(ddif, 2)}}}{{\volt}}), "
            r"así que con estos datos $R_V$ no se puede distinguir de infinito. "
            r"Solo puede darse una cota inferior: "
            rf"$R_V \gtrsim r\,V_{{ab}}/(|V_0-V_{{ab}}| + \Delta(V_0-V_{{ab}})) "
            rf"\approx \qty{{{cifras(cota, 2)}}}{{\ohm}}$, "
            r"lo que confirma que $R_V \gg r$ y que el voltímetro apenas perturba la medida."
        )
    else:
        Rv = r2 * Vab / dif
        dRv = (abs(Vab / dif) * dr2 + abs(r2 * b / dif ** 2) * dVab
               + abs(r2 * Vab / dif ** 2) * db)
        rv_txt = qty(Rv, dRv, r"\ohm")
        m["TextoRv"] = (
            rf"Sustituyendo, $R_V = {rv_txt}$. "
            r"Es mucho mayor que $r$, como corresponde a un buen voltímetro."
        )

    # ---- Cuestión 3: corriente de cortocircuito ----
    Isc = b / (-a)
    dIsc = db / abs(a) + abs(b) * da / a ** 2
    m["Isc"] = qty(Isc, dIsc, r"\milli\ampere")

    # ---- Potencia: x = R/r = V/(V0 − V), P = I·V ----
    P = [i * v for i, v in zip(Is, Vs)]                       # mW
    dP = [v * dI + i * dV for i, v in zip(Is, Vs)]            # mW
    xs = [v / c if c != 0 else float("inf") for v, c in zip(Vs, caida)]
    dxs = [(V0 * dV + v * dV0) / c ** 2 if c != 0 else 0 for v, c in zip(Vs, caida)]
    c_x, f_x = col([x if math.isfinite(x) else 0 for x in xs])
    c_P, f_P = col(P)
    filas_t2 = [rf"{sI[n]} & {sV[n]} & {c_Ri[n]} & {c_x[n]} & {c_P[n]} \\"
                for n in range(N)]
    m["TablaPotencia"] = (
        r"\begin{tabular}{S[table-format=" + f_I + "] S[table-format=" + f_V
        + "] S[table-format=" + f_Ri + "] S[table-format=" + f_x
        + "] S[table-format=" + f_P + r"]}\toprule "
        r"{$I$ (\si{\milli\ampere})} & {$V$ (\si{\volt})} & {$R_i$ (\si{\ohm})} & "
        r"{$R_i/r_i$} & {$P_i$ (\si{\milli\watt})} \\ \midrule "
        + " ".join(filas_t2) + r" \bottomrule\end{tabular}"
    )
    n_max = max(range(N), key=lambda n: P[n])
    Pteo = 1000 * b ** 2 / (4 * r2)                           # mW
    dPteo = Pteo * (2 * db / abs(b) + dr2 / abs(r2))          # |∂P/∂V0|ΔV0 + |∂P/∂r|Δr
    m["PMaxExp"] = qty(P[n_max], dP[n_max], r"\milli\watt")
    m["XMaxExp"] = rf"\num{{{c_x[n_max]}}}"
    m["ERXMax"] = rf"\qty{{{abs(xs[n_max] - 1) * 100:.0f}}}{{\percent}}"
    m["PMaxTeo"] = qty(Pteo, dPteo, r"\milli\watt")
    m["ERPMax"] = rf"\qty{{{abs(P[n_max] - Pteo) / Pteo * 100:.1f}}}{{\percent}}"
    m["CurvaVzero"], m["CurvaR"] = repr(b), repr(r2)
    validos = [x for x in xs if math.isfinite(x) and x > 0]
    log = len(validos) == N and max(validos) / min(validos) > 20
    m["EscalaX"] = "log" if log else "normal"
    m["XMin"] = repr(min(validos) * 0.7) if log else "0"
    m["XMax"] = repr(max(validos) * (1.4 if log else 1.1))

    # ---- CSV para pgfplots ----
    F_CSV.parent.mkdir(parents=True, exist_ok=True)
    with F_CSV.open("w", encoding="utf-8", newline="\n") as f:
        f.write("I,V,dI,dV,x,dx,P,dP\n")
        for n in range(N):
            if math.isfinite(xs[n]):
                f.write(f"{Is[n]!r},{Vs[n]!r},{dI!r},{dV!r},{xs[n]!r},{dxs[n]!r},"
                        f"{P[n]!r},{dP[n]!r}\n")

    escribir_tex(m, True)
    print(f"Generado {F_TEX.relative_to(BASE)} y {F_CSV.relative_to(BASE)}")
    graficas_excel(a, da, b, db, R2)
    pm = lambda x, dx: " ± ".join(redondear(x, dx))  # noqa: E731
    print(f"  Método 1: V0 = ({pm(V0, dV0)}) V   r = ({pm(rmed, var)}) Ω  (Δr = varianza)")
    print(f"  Regresión: a = ({va} ± {vda}) V/mA   b = ({vb} ± {vdb}) V   R² = {R2:.4f}")
    print(f"  Método 2: V0 = ({pm(b, db)}) V   r = ({pm(r2, dr2)}) Ω")
    print(f"  Isc = ({pm(Isc, dIsc)}) mA   P máx. experimental en R/r = {c_x[n_max]}")


if __name__ == "__main__":
    main()
