#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
P13 — Efecto fotoeléctrico. Constante de Planck.

Lee datos/p13-medidas.csv y datos/p13-constantes.csv, hace los cálculos que
pide el guion para los dos ensayos (1: sin diafragma; 2: con diafragma) y
escribe:

  secciones/p13-generado.tex   macros con resultados y tablas (las usa el .tex)
  datos/p13-procesados.csv     columnas para las gráficas de Excel

Las gráficas y ESTIMACION.LINEAL se hacen en Excel (codigo/p13_excel.ps1,
según el Tutorial_Excel) y el script comprueba que coinciden con su cálculo.

Cada ensayo se procesa por separado: si a uno le faltan voltajes, sus huecos
salen como \\todo{FALTA: ...} y el documento compila igualmente.

Uso (desde la carpeta fisica/):
    python codigo/p13_calculos.py              # usa datos/
    python codigo/p13_calculos.py otra/carpeta # usa otra carpeta de datos

Criterios aplicados (ver CRITERIOS.md):
  - f = c/λ; E_B (eV) = |V_B| (V); ajuste E_B = a f + b con f en 1e14 Hz;
  - h = a (eV·s → J·s), φ = −b, λ0 = c/f0 con f0 = −b/a;
  - resultados finales: error con 1 cifra significativa y magnitud redondeada
    en la misma posición (redondeo «mitad hacia arriba»);
  - comparación con h = 6,62607015e-34 J·s (valor exacto del SI).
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
F_MEDIDAS = DIR_DATOS / "p13-medidas.csv"
F_CONST = DIR_DATOS / "p13-constantes.csv"
F_TEX = BASE / "secciones" / "p13-generado.tex"
F_CSV = BASE / "datos" / "p13-procesados.csv"
F_XLSX = BASE / "datos" / "p13-graficas.xlsx"
F_LINEST = BASE / "datos" / "p13-linest.csv"
F_FIG = {1: BASE / "figuras" / "p13-regresion-1.png",
         2: BASE / "figuras" / "p13-regresion-2.png"}
PS1 = BASE / "codigo" / "p13_excel.ps1"

C = 299792458.0              # m/s
E = 1.602176634e-19          # C (J por eV)
H_REF = 6.62607015e-34       # J·s, exacto en el SI desde 2019
H_REF_EVS = H_REF / E        # eV·s
NOMBRE = {1: "Uno", 2: "Dos"}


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


def qty(x, dx, unidad, exp=0):
    """\\qty{(x ± dx)·10^exp}{unidad}; x y dx ya divididos entre 10^exp."""
    v, d = redondear(x, dx)
    pot = f" e{exp}" if exp else ""
    return rf"\qty{{{v} \pm {d}{pot}}}{{{unidad}}}"


def increl(x, dx):
    """Δx/|x| en %, con los valores ya redondeados (como el ejemplo de la guía)."""
    v, d = redondear(x, dx)
    return rf"\qty{{{cifras(100 * float(d) / abs(float(v)), 2)}}}{{\percent}}"


def decimales(s):
    return len(s.split(".")[1]) if "." in s else 0


def clasifica(er):
    if er < 1:
        return "medida muy exacta"
    if er < 3:
        return "medida aceptable"
    return "medida no aceptable"


def region(lam):
    if lam < 380:
        return "el ultravioleta"
    if lam <= 750:
        return "el visible"
    if lam <= 1400:
        return "el infrarrojo cercano"
    return "el infrarrojo"


# ------------------------------------------------------------ macros / salida
POR_ENSAYO = [
    "Tabla", "RegA", "RegDA", "RegB", "RegDB", "RegRdos",
    "H", "HeVs", "Phi", "IRH", "IRPhi", "EAH", "ERH", "ClasH",
]
MACROS = (["DatDeltaVB", "DatDiafragma"]
          + [m + NOMBRE[k] for k in (1, 2) for m in POR_ENSAYO]
          + ["FUmbral", "LambdaUmbral", "RegionUmbral", "CompH", "CompPhi"])


def escribir_tex(m, hay):
    lineas = [
        "% ARCHIVO GENERADO por codigo/p13_calculos.py — NO EDITAR A MANO.",
        "% Cambia los datos en datos/*.csv y vuelve a ejecutar el script.",
        r"\newif\ifPtreceUno", r"\PtreceUno" + ("true" if hay[1] else "false"),
        r"\newif\ifPtreceDos", r"\PtreceDos" + ("true" if hay[2] else "false"),
    ]
    for n in MACROS:
        lineas.append(rf"\newcommand{{\{n}}}{{{m[n]}}}")
    F_TEX.parent.mkdir(parents=True, exist_ok=True)
    F_TEX.write_text("\n".join(lineas) + "\n", encoding="utf-8")


def tabla(colores, lams, fs, sVB, EB):
    """Tabla del guion: color | λ | f | V_B | E_B (huecos FALTA si no hay datos)."""
    falta = r"{\todo{FALTA}}"
    dec = max((decimales(s) for s in sVB if s), default=2)
    filas = []
    for n, col in enumerate(colores):
        if sVB[n]:
            vb = sVB[n]
            eb = str(Decimal(repr(EB[n])).quantize(Decimal(1).scaleb(-dec), ROUND_HALF_UP))
        else:
            vb = eb = falta
        filas.append(rf"{col} & {lams[n]} & {fs[n]:.3f} & {vb} & {eb} \\")
    neg = "-" if any(s.startswith("-") for s in sVB) else ""
    fmt_vb = f"{neg}1.{dec}"
    return (r"\begin{tabular}{l S[table-format=3] S[table-format=1.3] "
            r"S[table-format=" + fmt_vb + r"] S[table-format=1." + str(dec) + r"]}\toprule "
            r"{Color del filtro} & {$\lambda$ (\si{\nano\metre})} & "
            r"{$f$ (\SI{e14}{\hertz})} & {$V_B$ (\si{\volt})} & "
            r"{$E_B$ (\si{\electronvolt})} \\ \midrule "
            + " ".join(filas) + r" \bottomrule\end{tabular}")


def regresion(xs, ys):
    """Mínimos cuadrados con los mismos a, Δa, b, Δb y R² que ESTIMACION.LINEAL."""
    N = len(xs)
    xm, ym = sum(xs) / N, sum(ys) / N
    Sxx = sum((x - xm) ** 2 for x in xs)
    a = sum((x - xm) * (y - ym) for x, y in zip(xs, ys)) / Sxx
    b = ym - a * xm
    SSres = sum((y - (a * x + b)) ** 2 for x, y in zip(xs, ys))
    SStot = sum((y - ym) ** 2 for y in ys)
    s = math.sqrt(SSres / (N - 2))
    da = s / math.sqrt(Sxx) or 1e-12
    db = s * math.sqrt(sum(x ** 2 for x in xs) / (N * Sxx)) or 1e-12
    R2 = 1 - SSres / SStot if SStot else 1.0
    return a, da, b, db, R2


def graficas_excel(ajustes):
    """Construye las gráficas en Excel y comprueba ESTIMACION.LINEAL."""
    r = subprocess.run(
        ["powershell", "-NoProfile", "-ExecutionPolicy", "Bypass",
         "-File", str(PS1), "-Base", str(BASE)],
        capture_output=True, text=True, encoding="utf-8", errors="replace")
    if r.returncode != 0 or not all(F_FIG[k].exists() for k in ajustes):
        print("ERROR al generar las gráficas en Excel:\n" + r.stdout + r.stderr)
        print("¿Está el libro datos/p13-graficas.xlsx abierto en Excel? Ciérralo y repite.")
        sys.exit(1)
    print(r.stdout.strip())
    _, filas = leer_csv(F_LINEST)
    for fila in filas:
        k = int(fila["ensayo"])
        ex = {c: float(fila[c]) for c in ("a", "da", "b", "db", "R2")}
        for nombre, mio in zip(("a", "da", "b", "db", "R2"), ajustes[k]):
            if abs(ex[nombre] - mio) > 1e-9 * max(1.0, abs(mio)):
                sys.exit(f"ESTIMACION.LINEAL de Excel (ensayo {k}) no coincide en "
                         f"{nombre}: Excel {ex[nombre]} / script {mio}")
    print("  ESTIMACION.LINEAL de Excel coincide con el cálculo del script.")


# -------------------------------------------------------------------- main
def main():
    _, const = leer_csv(F_CONST)
    cab, filas = leer_csv(F_MEDIDAS)
    for c in ("color", "lambda_nm", "VB1_V", "VB2_V"):
        if c not in cab:
            sys.exit(f"{F_MEDIDAS.name} debe tener las columnas color, lambda_nm, VB1_V, VB2_V")
    colores = [f["color"] for f in filas]
    lams = [f["lambda_nm"] for f in filas]
    fs = [C / (float(l) * 1e-9) / 1e14 for l in lams]          # 1e14 Hz

    m = {n: r"\todo{FALTA}" for n in MACROS}
    k0 = const[0] if const else {}
    dVB = float(k0["dVB_V"]) if k0.get("dVB_V") else None
    if dVB:
        m["DatDeltaVB"] = rf"\qty{{{k0['dVB_V']}}}{{\volt}}"
    else:
        m["DatDeltaVB"] = r"\todo{FALTA: sensibilidad del visor}"
    if k0.get("diafragma_mm"):
        m["DatDiafragma"] = rf"\qty{{{k0['diafragma_mm']}}}{{\milli\metre}}"
    else:
        m["DatDiafragma"] = r"\todo{FALTA: diámetro del diafragma}"

    hay, ajustes, res, procesados = {}, {}, {}, []
    for k in (1, 2):
        sVB = [f[f"VB{k}_V"] for f in filas]
        EB = [abs(float(s)) if s else 0.0 for s in sVB]       # eV
        m["Tabla" + NOMBRE[k]] = tabla(colores, lams, fs, sVB, EB)
        hay[k] = len(sVB) >= 3 and all(sVB) and dVB is not None
        if not hay[k]:
            continue
        a, da, b, db, R2 = regresion(fs, EB)
        ajustes[k] = (a, da, b, db, R2)
        sufijo = NOMBRE[k]
        va, vda = redondear(a, da)
        vb, vdb = redondear(b, db)
        m["RegA" + sufijo], m["RegDA" + sufijo] = rf"\num{{{va}}}", rf"\num{{{vda}}}"
        m["RegB" + sufijo], m["RegDB" + sufijo] = rf"\num{{{vb}}}", rf"\num{{{vdb}}}"
        m["RegRdos" + sufijo] = rf"\num{{{R2:.4f}}}"
        # a en eV/(1e14 Hz) -> h = a·1e-14 eV·s = a·1e-14·e J·s
        h34, dh34 = a * 1e-14 * E / 1e-34, da * 1e-14 * E / 1e-34   # en 1e-34 J·s
        h15, dh15 = a * 10, da * 10                                  # en 1e-15 eV·s
        phi, dphi = -b, db
        m["H" + sufijo] = qty(h34, dh34, r"\joule\second", -34)
        m["HeVs" + sufijo] = qty(h15, dh15, r"\electronvolt\second", -15)
        m["Phi" + sufijo] = qty(phi, dphi, r"\electronvolt")
        m["IRH" + sufijo], m["IRPhi" + sufijo] = increl(h34, dh34), increl(phi, dphi)
        ea = abs(h34 - H_REF / 1e-34)
        er = ea / (H_REF / 1e-34) * 100
        m["EAH" + sufijo] = rf"\qty{{{cifras(ea, 2)} e-34}}{{\joule\second}}"
        m["ERH" + sufijo] = rf"\qty{{{er:.1f}}}{{\percent}}"
        m["ClasH" + sufijo] = clasifica(er)
        res[k] = (h34, dh34, phi, dphi)
        dE = [dVB] * len(EB)
        procesados += [(k, f, e, d) for f, e, d in zip(fs, EB, dE)]

        if k == 1:  # longitud de onda umbral: f0 = −b/a, λ0 = c/f0
            f0 = -b / a
            df0 = db / abs(a) + abs(b) * da / a ** 2
            K = C / 1e14 / 1e-9                                    # nm·(1e14 Hz)
            lam0 = K / f0
            dlam0 = K * (da / abs(b) + abs(a) * db / b ** 2)
            m["FUmbral"] = qty(f0, df0, r"\hertz", 14)
            m["LambdaUmbral"] = qty(lam0, dlam0, r"\nano\metre")
            m["RegionUmbral"] = region(lam0)

    if hay[1] and hay[2]:
        def comparar(x1, dx1, x2, dx2, unidad):
            d, s = abs(x1 - x2), dx1 + dx2
            ok = d <= s
            return ((r"son compatibles" if ok else r"no son compatibles")
                    + rf": su diferencia (\qty{{{cifras(d, 2)}{unidad[1]}}}{{{unidad[0]}}}) "
                    + ("no supera" if ok else "supera")
                    + rf" la suma de sus incertidumbres (\qty{{{cifras(s, 2)}{unidad[1]}}}{{{unidad[0]}}})")
        h1, dh1, p1, dp1 = res[1]
        h2, dh2, p2, dp2 = res[2]
        m["CompH"] = comparar(h1, dh1, h2, dh2, (r"\joule\second", " e-34"))
        m["CompPhi"] = comparar(p1, dp1, p2, dp2, (r"\electronvolt", ""))

    escribir_tex(m, hay)
    viejos = [F_XLSX, F_LINEST, *F_FIG.values()]
    if not ajustes:
        for f in [F_CSV, *viejos]:
            if f.exists():
                f.unlink()
        print(f"Sin datos completos: generado {F_TEX.relative_to(BASE)} con marcadores FALTA.")
        return
    for k in (1, 2):                      # no dejar la gráfica de un ensayo sin datos
        if k not in ajustes and F_FIG[k].exists():
            F_FIG[k].unlink()
    with F_CSV.open("w", encoding="utf-8", newline="\n") as f:
        f.write("ensayo,f,E,dE\n")
        for k, fr, e, d in procesados:
            f.write(f"{k},{fr!r},{e!r},{d!r}\n")
    print(f"Generado {F_TEX.relative_to(BASE)} y {F_CSV.relative_to(BASE)}")
    graficas_excel(ajustes)
    for k, (a, da, b, db, R2) in ajustes.items():
        h34, dh34, phi, dphi = res[k]
        print(f"  Ensayo {k}: a = ({' ± '.join(redondear(a, da))}) eV/1e14Hz  "
              f"b = ({' ± '.join(redondear(b, db))}) eV  R² = {R2:.4f}")
        print(f"            h = ({' ± '.join(redondear(h34, dh34))})e-34 J·s   "
              f"φ = ({' ± '.join(redondear(phi, dphi))}) eV")


if __name__ == "__main__":
    main()
