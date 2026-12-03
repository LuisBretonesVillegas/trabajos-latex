# P2 - Graficas y regresion en Microsoft Excel, siguiendo el Tutorial_Excel
# del Aula Virtual (igual que p7_excel.ps1 y p13_excel.ps1):
#   - dispersion (X, Y) solo con marcadores, sin unir los puntos
#   - titulo y ejes con magnitud y unidades
#   - V frente a ln r: linea de tendencia Lineal con "Presentar ecuacion" y
#     "Presentar R cuadrado"; ESTIMACION.LINEAL(valores_y; valores_x; VERDADERO;
#     VERDADERO) para a, b, Da, Db
#   - V frente a r: se ve que no es lineal; linea de tendencia Logaritmica
#   - barras de error horizontales (Dr, Dln r) y verticales (DV)
#   - Parte 1: puntos (x, y) de cada equipotencial, circunferencia de radio
#     medio que se ajusta a ellos, aro y electrodo central
#
# Lo llama codigo/p2_calculos.py al final; no hace falta ejecutarlo a mano.
# Entrada : datos/p2-puntos.csv, datos/p2-ep.csv, datos/p2-geometria.csv
# Salida  : datos/p2-graficas.xlsx           hojas con datos, ajuste y graficas
#           figuras/p2-equipotenciales.png   Parte 1
#           figuras/p2-v-r.png               V frente a r
#           figuras/p2-v-lnr.png             V frente a ln r (regresion)
#           datos/p2-linest.csv              ESTIMACION.LINEAL (para comprobar)
#
# Las imagenes se exportan con Chart.Export (PNG), que NO usa la impresora.
# Este .ps1 se guarda en UTF-8 CON BOM a proposito (Windows PowerShell 5.1).
param([Parameter(Mandatory = $true)][string]$Base)

$ErrorActionPreference = 'Stop'
$inv = [Globalization.CultureInfo]::InvariantCulture
function D($s) { [double]::Parse([string]$s, $inv) }

$puntos = @(Import-Csv (Join-Path $Base 'datos\p2-puntos.csv'))
$ep     = @(Import-Csv (Join-Path $Base 'datos\p2-ep.csv'))
$g      = @(Import-Csv (Join-Path $Base 'datos\p2-geometria.csv'))[0]
$xlsx   = Join-Path $Base 'datos\p2-graficas.xlsx'
$lin    = Join-Path $Base 'datos\p2-linest.csv'
if ($ep.Count -lt 3) { throw "p2-ep.csv necesita al menos 3 equipotenciales" }
$xc = D $g.xc; $yc = D $g.yc; $Ra = D $g.R; $ah = D $g.a

# Constantes de Excel
$xlXYScatter = -4169; $xlXYScatterSmoothNoMarkers = 73
$xlLinear = -4132; $xlLogarithmic = -4133
$xlCategory = 1; $xlValue = 2; $xlBottom = -4107
$xlX = -4168; $xlY = 1; $xlBoth = 1; $xlCustom = -4114
$xlMarkerCircle = 8; $xlMarkerNone = -4142; $xlWorkbook = 51
$rojo = 255; $azul = 12611584; $negro = 0; $gris = 8421504   # BGR
# Un color por equipotencial (BGR), del aro (V bajo) al hilo (V alto)
$paleta = @(12611584, 3381759, 5287936, 10498160, 39423, 13209, 8388736, 6697881, 32768)

function Set-Base($ch, [double]$Esc, [string]$titulo, [string]$tx, [string]$ty) {
    $ch.ChartType = $xlXYScatter
    while ($ch.SeriesCollection().Count -gt 0) { $ch.SeriesCollection(1).Delete() }
    $ch.ChartArea.Font.Name = 'Times New Roman'
    $ch.ChartArea.Font.Size = [double](9 * $Esc)
    $ch.ChartArea.Format.Line.Visible = 0
    $ch.HasTitle = $true
    $ch.ChartTitle.Text = $titulo
    $ch.ChartTitle.Font.Size = [double](11 * $Esc)
    $ch.ChartTitle.Font.Bold = $true
    foreach ($par in @(@($xlCategory, $tx), @($xlValue, $ty))) {
        $ax = $ch.Axes($par[0])
        $ax.HasTitle = $true
        $ax.AxisTitle.Text = $par[1]
        $ax.HasMajorGridlines = $true
        $ax.MajorGridlines.Format.Line.Weight = [double](0.75 * $Esc)
        $ax.Format.Line.Weight = [double](0.75 * $Esc)
    }
}

function Add-Puntos($ch, [double]$Esc, [string]$nombre, $xs, $ys, [int]$color) {
    $s = $ch.SeriesCollection().NewSeries()
    $s.Name = $nombre
    $s.XValues = $xs; $s.Values = $ys
    $s.ChartType = $xlXYScatter
    $s.MarkerStyle = $xlMarkerCircle
    $s.MarkerSize = [int][math]::Min(72, [math]::Round(5 * $Esc))
    $s.MarkerBackgroundColor = $color
    $s.MarkerForegroundColor = $color
    $s.Format.Line.Visible = 0          # sin unir los puntos
    return $s
}

function Add-Linea($ch, [double]$Esc, [string]$nombre, $xs, $ys, [int]$color, [double]$grosor) {
    $s = $ch.SeriesCollection().NewSeries()
    $s.Name = $nombre
    $s.XValues = $xs; $s.Values = $ys
    $s.ChartType = $xlXYScatterSmoothNoMarkers
    $s.MarkerStyle = $xlMarkerNone
    $s.Format.Line.Visible = -1
    $s.Format.Line.ForeColor.RGB = $color
    $s.Format.Line.Weight = [double]($grosor * $Esc)
    return $s
}

function Set-Tendencia($s, [int]$tipo, [string]$nombre, [double]$Esc) {
    $tl = $s.Trendlines().Add($tipo)
    $tl.Name = $nombre
    $tl.DisplayEquation = $true
    $tl.DisplayRSquared = $true
    $tl.Format.Line.ForeColor.RGB = $rojo
    $tl.Format.Line.Weight = [double](1.5 * $Esc)
    $tl.DataLabel.NumberFormatLocal = '0' + $script:dec + '0000'
    $tl.DataLabel.Font.Size = [double](10 * $Esc)
    $tl.DataLabel.Font.Bold = $true
    return $tl
}

# ---- Parte 1: mapa de equipotenciales (x, y) ----
function New-Mapa($ws, [double]$Esc, [double]$x, [double]$y) {
    $lado = [double](330 * $Esc)
    $co = $ws.ChartObjects().Add($x, $y, $lado + [double](80 * $Esc), $lado + [double](20 * $Esc))
    $ch = $co.Chart
    Set-Base $ch $Esc 'Líneas equipotenciales del cable coaxial' 'x (cm)' 'y (cm)'
    $ch.HasLegend = $false
    # circunferencias en la hoja (columnas a partir de la J): aro y una por EP
    $ns = 73
    $circs = New-Object System.Collections.ArrayList
    [void]$circs.Add(@('Aro (0 V)', $Ra))
    foreach ($q in $ep) { [void]$circs.Add(@(("{0} V" -f $q.V), (D $q.r))) }
    $col = 0
    foreach ($radio in $circs) {
        $c0 = 10 + 2 * $col
        $ws.Cells.Item(1, $c0).Value2 = $radio[0] + ' x'
        $ws.Cells.Item(1, $c0 + 1).Value2 = $radio[0] + ' y'
        for ($i = 0; $i -lt $ns; $i++) {
            $t = 2 * [math]::PI * $i / ($ns - 1)
            $ws.Cells.Item($i + 2, $c0).Formula = ([double]($xc + $radio[1] * [math]::Cos($t))).ToString('R', $inv)
            $ws.Cells.Item($i + 2, $c0 + 1).Formula = ([double]($yc + $radio[1] * [math]::Sin($t))).ToString('R', $inv)
        }
        $col++
    }
    $rx = { param($c0) $ws.Range($ws.Cells.Item(2, $c0), $ws.Cells.Item($ns + 1, $c0)) }
    [void](Add-Linea $ch $Esc 'Aro (0 V)' (& $rx 10) (& $rx 11) $negro 2.5)
    $fila = 2
    for ($e = 0; $e -lt $ep.Count; $e++) {
        $V = $ep[$e].V
        $color = $paleta[$e % $paleta.Count]
        $n = @($puntos | Where-Object { $_.V -eq $V }).Count
        $xs = $ws.Range("A$fila`:A$($fila + $n - 1)"); $ys = $ws.Range("B$fila`:B$($fila + $n - 1)")
        [void](Add-Puntos $ch $Esc "$V V (puntos)" $xs $ys $color)
        $c0 = 12 + 2 * $e
        $l = Add-Linea $ch $Esc ("{0} V" -f (D $V).ToString('0.##', $inv)) (& $rx $c0) (& $rx ($c0 + 1)) $color 1.25
        $fila += $n
    }
    $h = Add-Puntos $ch $Esc 'Electrodo central' $xc $yc $negro
    $h.MarkerSize = [int][math]::Min(72, [math]::Round(7 * $Esc))
    # leyenda a la derecha solo con las lineas (no con las series de puntos)
    $ch.HasLegend = $true
    $ch.Legend.Position = -4152          # xlLegendPositionRight
    # En el informe el mapa se reduce mas que las otras graficas: letra mayor
    # para que ejes, leyenda y titulo se lean igual de bien.
    $ch.ChartArea.Font.Size = [double](13 * $Esc)
    $ch.ChartTitle.Font.Size = [double](14 * $Esc)
    $ch.Legend.Font.Size = [double](13 * $Esc)
    # Excel ordena la leyenda por tipo: primero las 1 + n lineas (aro y EP),
    # luego las n series de puntos y al final el electrodo central
    $n = $ep.Count
    for ($i = 1 + 2 * $n; $i -ge 2 + $n; $i--) { [void]$ch.Legend.LegendEntries($i).Delete() }
    # misma escala en los dos ejes, centrada en el electrodo central
    $m = [math]::Ceiling($Ra * 1.15)
    foreach ($par in @(@($xlCategory, $xc), @($xlValue, $yc))) {
        $ax = $ch.Axes($par[0])
        $ax.MinimumScale = [double]([math]::Floor($par[1] - $m))
        $ax.MaximumScale = [double]([math]::Floor($par[1] - $m) + 2 * $m)
        $ax.MajorUnit = [double]2
    }
    # area de trazado cuadrada (misma escala en x y en y), centrada
    $pa = $ch.PlotArea
    $q = [double][math]::Min($pa.InsideWidth, $pa.InsideHeight)
    $pa.InsideLeft = [double]($pa.InsideLeft + ($pa.InsideWidth - $q) / 2)
    $pa.InsideWidth = $q
    $pa.InsideHeight = $q
    return $co
}

# ---- V frente a r y V frente a ln r ----
function New-Grafica($ws, [double]$Esc, [double]$x, [double]$y, [bool]$log) {
    $co = $ws.ChartObjects().Add($x, $y, [double](300 * $Esc), [double](230 * $Esc))
    $ch = $co.Chart
    $u = $ep.Count + 1
    if ($log) {
        Set-Base $ch $Esc 'Potencial frente a ln r' 'ln r  (r en cm)' 'Potencial, V (V)'
        $xs = $ws.Range("E2:E$u"); $dx = $ws.Range("F2:F$u")
    } else {
        Set-Base $ch $Esc 'Potencial frente a la distancia al electrodo central' 'Distancia, r (cm)' 'Potencial, V (V)'
        $xs = $ws.Range("C2:C$u"); $dx = $ws.Range("D2:D$u")
    }
    $ch.HasLegend = $true
    $ch.Legend.Position = $xlBottom
    $s = Add-Puntos $ch $Esc 'Datos experimentales' $xs $ws.Range("A2:A$u") $azul
    [void]$s.ErrorBar($xlX, $xlBoth, $xlCustom, $dx, $dx)
    [void]$s.ErrorBar($xlY, $xlBoth, $xlCustom, $ws.Range("B2:B$u"), $ws.Range("B2:B$u"))
    try {
        $s.ErrorBars.Format.Line.Weight = [double](0.75 * $Esc)
    } catch { }
    if ($log) {
        $tl = Set-Tendencia $s $xlLinear 'Ajuste lineal (y = a x + b)' $Esc
    } else {
        $tl = Set-Tendencia $s $xlLogarithmic 'Ajuste logarítmico (y = a ln x + b)' $Esc
    }
    $ch.Axes($xlCategory).TickLabels.NumberFormatLocal = '0' + $script:dec + '0'
    $ch.Axes($xlValue).MinimumScale = [double]0
    $ch.Axes($xlCategory).Crosses = 4    # eje V a la izquierda (xlAxisCrossesMinimum)
    # Ecuacion y R2 FUERA de la cuadricula: se baja el area de trazado y la
    # etiqueta va en la franja libre entre el titulo y la grafica (las dos
    # graficas van lado a lado en el informe: no se les puede quitar anchura).
    $pa = $ch.PlotArea
    $hueco = [double](40 * $Esc)
    $pa.Top = [double]($pa.Top + $hueco)
    $pa.Height = [double]($pa.Height - $hueco)
    $dl = $tl.DataLabel
    $dl.Left = [double]($pa.InsideLeft + ($pa.InsideWidth - $dl.Width) / 2)
    $dl.Top  = [double]($pa.Top - $dl.Height - 2 * $Esc)
    return $co
}

function Export-Png($co, [string]$destino) {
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
    while ($wb.Worksheets.Count -lt 2) { [void]$wb.Worksheets.Add([Type]::Missing, $wb.Worksheets.Item($wb.Worksheets.Count)) }

    # Hoja 1: puntos de las equipotenciales (Parte 1)
    $wm = $wb.Worksheets.Item(1)
    $wm.Name = 'Equipotenciales'
    $wm.Range('A1').Value2 = 'x (cm)'; $wm.Range('B1').Value2 = 'y (cm)'; $wm.Range('C1').Value2 = 'V (V)'
    for ($i = 0; $i -lt $puntos.Count; $i++) {
        $wm.Cells.Item($i + 2, 1).Formula = [string]$puntos[$i].x
        $wm.Cells.Item($i + 2, 2).Formula = [string]$puntos[$i].y
        $wm.Cells.Item($i + 2, 3).Formula = [string]$puntos[$i].V
    }

    # Hoja 2: V, r, ln r (Parte 2) y ESTIMACION.LINEAL
    $ws = $wb.Worksheets.Item(2)
    $ws.Name = 'Regresion'
    $cab = @('V (V)', 'ΔV (V)', 'r (cm)', 'Δr (cm)', 'ln r', 'Δ(ln r)')
    for ($c = 0; $c -lt $cab.Count; $c++) { $ws.Cells.Item(1, $c + 1).Value2 = $cab[$c] }
    $campos = @('V', 'dV', 'r', 'dr', 'lnr', 'dlnr')
    for ($i = 0; $i -lt $ep.Count; $i++) {
        for ($c = 0; $c -lt 6; $c++) { $ws.Cells.Item($i + 2, $c + 1).Formula = [string]$ep[$i].($campos[$c]) }
    }
    $u = $ep.Count + 1
    $ws.Range('I1').Value2 = 'ESTIMACION.LINEAL(V; ln r; VERDADERO; VERDADERO)'
    $ws.Range('I2').Value2 = 'a  (V)'; $ws.Range('J2').Value2 = 'b  (V)'
    $ws.Range('H3').Value2 = 'valor';      $ws.Range('H4').Value2 = 'error'
    $ws.Range('H5').Value2 = 'R2 | s_y';  $ws.Range('H6').Value2 = 'F | gl'
    $ws.Range('H7').Value2 = 'SCreg | SCres'
    for ($f = 1; $f -le 5; $f++) {
        for ($c = 1; $c -le 2; $c++) {
            $ws.Cells.Item($f + 2, $c + 8).Formula = "=INDEX(LINEST(A2:A$u,E2:E$u,TRUE,TRUE),$f,$c)"
        }
    }
    $xl.Calculate()

    [void](New-Mapa $wm 1 300 20)
    [void](New-Grafica $ws 1 20 260 $false)
    [void](New-Grafica $ws 1 340 260 $true)
    $wm.Columns('A:C').AutoFit() | Out-Null
    $ws.Columns('A:J').AutoFit() | Out-Null
    $vals = foreach ($cel in 'I3', 'I4', 'J3', 'J4', 'I5') { ([double]$ws.Range($cel).Value2).ToString('R', $inv) }
    @('a,da,b,db,R2', ($vals -join ',')) -join "`n" | Set-Content -Path $lin -Encoding ASCII

    $wm.Activate()
    if (Test-Path $xlsx) { Remove-Item $xlsx -Force }
    $wb.SaveAs($xlsx, $xlWorkbook)

    # Graficas para el informe (al triple) -> PNG, sin pasar por impresora
    Export-Png (New-Mapa $wm 3 20 1400) (Join-Path $Base 'figuras\p2-equipotenciales.png')
    Export-Png (New-Grafica $ws 3 20 1400 $false) (Join-Path $Base 'figuras\p2-v-r.png')
    Export-Png (New-Grafica $ws 3 20 2400 $true) (Join-Path $Base 'figuras\p2-v-lnr.png')
    $wb.Close($false)
    Write-Output 'Excel: generado datos\p2-graficas.xlsx y figuras\p2-{equipotenciales,v-r,v-lnr}.png'
}
finally {
    $xl.Quit()
    [void][Runtime.InteropServices.Marshal]::ReleaseComObject($xl)
    [GC]::Collect(); [GC]::WaitForPendingFinalizers()
}
