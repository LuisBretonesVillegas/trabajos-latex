# P7 - Graficas y regresion en Microsoft Excel, siguiendo el Tutorial_Excel
# del Aula Virtual:
#   - dispersion (X, Y) solo con marcadores, sin unir los puntos
#   - titulo y ejes con magnitud y unidades
#   - linea de tendencia Lineal con "Presentar ecuacion" y "Presentar R cuadrado"
#   - ESTIMACION.LINEAL(valores_y; valores_x; VERDADERO; VERDADERO) para a, b, Da, Db
#   - barras de error personalizadas (Dx, Dy) como pide la guia de teoria de la medida
#
# Lo llama codigo/p7_calculos.py al final; no hace falta ejecutarlo a mano.
# Entrada : datos/p7-procesados.csv (lo genera p7_calculos.py)
# Salida  : datos/p7-graficas.xlsx        libro de Excel con datos, ajuste y graficas
#           figuras/p7-regresion.png      grafica V-I con recta de regresion
#           figuras/p7-potencia.png       grafica P frente a R/r
#           datos/p7-linest.csv           resultado de ESTIMACION.LINEAL (para comprobar)
#
# Las imagenes se exportan con Chart.Export (PNG), que NO usa la impresora.
# Para que se impriman nitidas, la grafica que se exporta se construye al
# triple de tamano (letras, puntos y lineas incluidos): unos 300 ppp en papel.
#
# Este .ps1 se guarda en UTF-8 CON BOM a proposito: Windows PowerShell 5.1 lee
# mal las tildes de un UTF-8 sin BOM (la regla "sin BOM" es para los .tex).
param([Parameter(Mandatory = $true)][string]$Base)

$ErrorActionPreference = 'Stop'
$inv = [Globalization.CultureInfo]::InvariantCulture
function D([string]$s) { [double]::Parse($s, $inv) }

$csv  = Join-Path $Base 'datos\p7-procesados.csv'
$xlsx = Join-Path $Base 'datos\p7-graficas.xlsx'
$png1 = Join-Path $Base 'figuras\p7-regresion.png'
$png2 = Join-Path $Base 'figuras\p7-potencia.png'
$lin  = Join-Path $Base 'datos\p7-linest.csv'

$filas = @(Import-Csv $csv)
$N = $filas.Count
if ($N -lt 3) { throw "p7-procesados.csv tiene menos de 3 filas" }

# Constantes de Excel
$xlXYScatter = -4169; $xlXYScatterSmoothNoMarkers = 73; $xlXYScatterLinesNoMarkers = 75
$xlLinear = -4132; $xlCategory = 1; $xlValue = 2; $xlBottom = -4107
$xlY = 1; $xlX = -4168; $xlBoth = 1; $xlCustom = -4114
$xlMarkerCircle = 8; $xlWorkbook = 51
$rojo = 255; $azul = 12611584; $gris = 8421504   # colores en BGR

function Set-EstiloGrafica($ch, [double]$K, [string]$titulo, [string]$tx, [string]$ty) {
    # Primero la fuente general; despues los tamanos particulares (titulo).
    $ch.ChartArea.Font.Name = 'Times New Roman'
    $ch.ChartArea.Font.Size = [double](9 * $K)
    $ch.ChartArea.Format.Line.Visible = 0
    $ch.HasTitle = $true
    $ch.ChartTitle.Text = $titulo
    $ch.ChartTitle.Font.Size = [double](11 * $K)
    $ch.ChartTitle.Font.Bold = $true
    foreach ($par in @(@($xlCategory, $tx), @($xlValue, $ty))) {
        $ax = $ch.Axes($par[0])
        $ax.HasTitle = $true
        $ax.AxisTitle.Text = $par[1]
        $ax.HasMajorGridlines = $true
        $ax.MajorGridlines.Format.Line.Weight = [double](0.75 * $K)
        $ax.Format.Line.Weight = [double](0.75 * $K)
    }
    $ch.HasLegend = $true
    $ch.Legend.Position = $xlBottom
}

function Add-SeriePuntos($ch, [double]$K, $nombre, $rx, $ry, $rdx, $rdy) {
    $s = $ch.SeriesCollection().NewSeries()
    $s.Name = $nombre
    $s.XValues = $rx
    $s.Values = $ry
    $s.ChartType = $xlXYScatter
    $s.MarkerStyle = $xlMarkerCircle
    $s.MarkerSize = [int][math]::Min(72, [math]::Round(5 * $K))
    $s.MarkerBackgroundColor = $azul
    $s.MarkerForegroundColor = $azul
    $s.Format.Line.Visible = 0          # sin unir los puntos
    [void]$s.ErrorBar($xlY, $xlBoth, $xlCustom, $rdy, $rdy)
    [void]$s.ErrorBar($xlX, $xlBoth, $xlCustom, $rdx, $rdx)
    try { $s.ErrorBars.Format.Line.Weight = [double](0.75 * $K) } catch { }
    return $s
}

function New-GraficaRegresion($ws, [double]$K, [double]$x, [double]$y) {
    $co = $ws.ChartObjects().Add($x, $y, [double](430 * $K), [double](250 * $K))
    $ch = $co.Chart
    $ch.ChartType = $xlXYScatter
    while ($ch.SeriesCollection().Count -gt 0) { $ch.SeriesCollection(1).Delete() }
    Set-EstiloGrafica $ch $K 'Curva característica del generador (V frente a I)' `
        'Intensidad, I (mA)' 'Tensión en bornes, V (V)'
    $s = Add-SeriePuntos $ch $K 'Datos experimentales' $rI $rV $rdI $rdV
    $t = $s.Trendlines().Add($xlLinear)
    $t.Name = 'Ajuste lineal (V = a I + b)'
    $t.DisplayEquation = $true
    $t.DisplayRSquared = $true
    $t.Format.Line.ForeColor.RGB = $rojo
    $t.Format.Line.DashStyle = 1
    $t.Format.Line.Weight = [double](1.5 * $K)
    # Formato con el separador decimal de ESTE Excel (en español «,»: con
    # NumberFormat='0.00000' saldría «-000.000x», el punto se toma como miles).
    $t.DataLabel.NumberFormatLocal = '0' + $script:dec + '00000'
    $t.DataLabel.Font.Size = [double](10 * $K)
    $t.DataLabel.Font.Bold = $true
    # Etiqueta arriba a la derecha (la recta baja: esa esquina queda libre)
    $pa = $ch.PlotArea
    $t.DataLabel.Left = [double]($pa.InsideLeft + 0.62 * $pa.InsideWidth)
    $t.DataLabel.Top  = [double]($pa.InsideTop + 0.05 * $pa.InsideHeight)
    return $co
}

function New-GraficaPotencia($ws, [double]$K, [double]$x, [double]$y) {
    $co = $ws.ChartObjects().Add($x, $y, [double](270 * $K), [double](230 * $K))
    $ch = $co.Chart
    $ch.ChartType = $xlXYScatter
    while ($ch.SeriesCollection().Count -gt 0) { $ch.SeriesCollection(1).Delete() }
    Set-EstiloGrafica $ch $K 'Potencia disipada en R frente a R/r' `
        'Cociente de resistencias, R/r' 'Potencia, P (mW)'
    [void](Add-SeriePuntos $ch $K 'Datos experimentales' $rX $rP $rdX $rdP)
    $s2 = $ch.SeriesCollection().NewSeries()
    $s2.Name = 'Curva teórica (Método 2)'
    $s2.ChartType = $xlXYScatterSmoothNoMarkers
    $s2.XValues = $ws.Range("M2:M$um"); $s2.Values = $ws.Range("N2:N$um")
    $s2.Format.Line.ForeColor.RGB = $rojo
    $s2.Format.Line.Weight = [double](1.5 * $K)
    $s3 = $ch.SeriesCollection().NewSeries()
    $s3.Name = 'R/r = 1'
    $s3.ChartType = $xlXYScatterLinesNoMarkers
    $s3.XValues = $ws.Range('P2:P3'); $s3.Values = $ws.Range('Q2:Q3')
    $s3.Format.Line.ForeColor.RGB = $gris
    $s3.Format.Line.DashStyle = 4
    $s3.Format.Line.Weight = [double](1 * $K)
    $ax = $ch.Axes($xlCategory)
    $ax.MaximumScale = [double]$a1; $ax.MinimumScale = [double]$a0
    $ch.Axes($xlValue).MinimumScale = [double]0
    $ch.Axes($xlValue).MaximumScale = [double]($pmax * 1.15)
    return $co
}

function Export-Png($co, [string]$destino) {
    # Chart.Export a veces deja un PNG de 0 bytes si la gráfica no está
    # activa/dibujada: se activa antes y se reintenta.
    for ($n = 1; $n -le 3; $n++) {
        if (Test-Path $destino) { Remove-Item $destino -Force }
        $co.Activate()
        $co.Chart.Refresh()
        Start-Sleep -Milliseconds 300
        [void]$co.Chart.Export($destino, 'PNG')
        if ((Test-Path $destino) -and ((Get-Item $destino).Length -gt 0)) { return }
    }
    throw "No se pudo exportar $destino (PNG vacío)"
}

$xl = New-Object -ComObject Excel.Application
$xl.Visible = $false
$xl.DisplayAlerts = $false
try {
    $script:dec = [string]$xl.International(3)   # xlDecimalSeparator
    $wb = $xl.Workbooks.Add()
    $ws = $wb.Worksheets.Item(1)
    $ws.Name = 'Datos P7'

    # ---- Datos (seccion 2 del tutorial: una fila por medida, cabeceras con unidades)
    $cab = @('I (mA)', 'V (V)', 'ΔI (mA)', 'ΔV (V)', 'R/r', 'Δ(R/r)', 'P (mW)', 'ΔP (mW)')
    for ($c = 0; $c -lt $cab.Count; $c++) { $ws.Cells.Item(1, $c + 1).Value2 = $cab[$c] }
    $cols = @('I', 'V', 'dI', 'dV', 'x', 'dx', 'P', 'dP')
    for ($i = 0; $i -lt $N; $i++) {
        for ($c = 0; $c -lt $cols.Count; $c++) {
            # .Formula usa siempre el formato ingles (punto decimal): Excel lo
            # guarda como numero sea cual sea la configuracion regional.
            $ws.Cells.Item($i + 2, $c + 1).Formula = [string]($filas[$i].PSObject.Properties[$cols[$c]].Value)
        }
    }
    $u = $N + 1
    $rI = $ws.Range("A2:A$u"); $rV = $ws.Range("B2:B$u")
    $rdI = $ws.Range("C2:C$u"); $rdV = $ws.Range("D2:D$u")
    $rX = $ws.Range("E2:E$u"); $rdX = $ws.Range("F2:F$u")
    $rP = $ws.Range("G2:G$u"); $rdP = $ws.Range("H2:H$u")

    # ---- ESTIMACION.LINEAL (seccion 7 del tutorial)
    # Cada celda = INDICE(ESTIMACION.LINEAL(...); fila; col): mismo resultado que
    # la formula matricial del tutorial y funciona en cualquier version de Excel.
    $ws.Range('J1').Value2 = 'ESTIMACION.LINEAL(V; I; VERDADERO; VERDADERO)'
    $ws.Range('J2').Value2 = 'a  (V/mA)'; $ws.Range('K2').Value2 = 'b  (V)'
    $ws.Range('I3').Value2 = 'valor';      $ws.Range('I4').Value2 = 'error'
    $ws.Range('I5').Value2 = 'R2 | s_y';  $ws.Range('I6').Value2 = 'F | gl'
    $ws.Range('I7').Value2 = 'SCreg | SCres'
    for ($f = 1; $f -le 5; $f++) {
        for ($c = 1; $c -le 2; $c++) {
            $ws.Cells.Item($f + 2, $c + 9).Formula = "=INDEX(LINEST(B2:B$u,A2:A$u,TRUE,TRUE),$f,$c)"
        }
    }
    $ws.Range('I9').Value2  = 'V0 = b (V)';    $ws.Range('J9').Formula  = '=K3'
    $ws.Range('I10').Value2 = 'ΔV0 = Δb (V)';  $ws.Range('J10').Formula = '=K4'
    $ws.Range('I11').Value2 = 'r = -a (Ω)';    $ws.Range('J11').Formula = '=-J3*1000'
    $ws.Range('I12').Value2 = 'Δr = Δa (Ω)';   $ws.Range('J12').Formula = '=J4*1000'

    # ---- Curva teorica P(R/r) = V0^2/r * x/(1+x)^2  (en mW), con V0 y r de la regresion
    $xmax = ($filas | ForEach-Object { D $_.x } | Measure-Object -Maximum).Maximum
    $a0 = 0; $a1 = $xmax * 1.1     # eje R/r lineal: la guia pide escalas uniformes
    $M = 120
    $ws.Range('M1').Value2 = 'R/r (curva)'; $ws.Range('N1').Value2 = 'P teórica (mW)'
    for ($k = 0; $k -lt $M; $k++) {
        $xv = $a0 + ($a1 - $a0) * $k / ($M - 1)
        $ws.Cells.Item($k + 2, 13).Formula = $xv.ToString('R', $inv)
        $ws.Cells.Item($k + 2, 14).Formula = "=1000*`$J`$9^2/`$J`$11*M$($k + 2)/(1+M$($k + 2))^2"
    }
    $um = $M + 1
    $pmax = ($filas | ForEach-Object { D $_.P } | Measure-Object -Maximum).Maximum
    $ws.Range('P1').Value2 = 'R/r = 1'
    $ws.Range('P2').Formula = '1'; $ws.Range('P3').Formula = '1'
    $ws.Range('Q2').Formula = '0'
    $ws.Range('Q3').Formula = ($pmax * 1.15).ToString('R', $inv)
    $xl.Calculate()

    # ---- Graficas del libro (tamano normal) y guardar
    [void](New-GraficaRegresion $ws 1 20 280)
    [void](New-GraficaPotencia  $ws 1 470 280)
    $ws.Columns('A:Q').AutoFit() | Out-Null
    if (Test-Path $xlsx) { Remove-Item $xlsx -Force }
    $wb.SaveAs($xlsx, $xlWorkbook)

    # ---- Graficas para el informe (al triple) -> PNG, sin pasar por impresora
    $K = 3
    Export-Png (New-GraficaRegresion $ws $K 20 900) $png1
    Export-Png (New-GraficaPotencia  $ws $K 20 1800) $png2

    $vals = foreach ($cel in 'J3', 'J4', 'K3', 'K4', 'J5') { ([double]$ws.Range($cel).Value2).ToString('R', $inv) }
    "a,da,b,db,R2`n" + ($vals -join ',') | Set-Content -Path $lin -Encoding ASCII
    $wb.Close($false)    # el libro ya esta guardado; las graficas grandes no se guardan
    Write-Output "Excel: generado datos\p7-graficas.xlsx, figuras\p7-regresion.png y figuras\p7-potencia.png"
}
finally {
    $xl.Quit()
    [void][Runtime.InteropServices.Marshal]::ReleaseComObject($xl)
    [GC]::Collect(); [GC]::WaitForPendingFinalizers()
}
