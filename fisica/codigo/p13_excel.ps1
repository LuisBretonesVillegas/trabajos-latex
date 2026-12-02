# P13 - Graficas y regresion en Microsoft Excel, siguiendo el Tutorial_Excel
# del Aula Virtual (igual que p7_excel.ps1):
#   - dispersion (X, Y) solo con marcadores, sin unir los puntos
#   - titulo y ejes con magnitud y unidades
#   - linea de tendencia Lineal con "Presentar ecuacion" y "Presentar R cuadrado"
#   - ESTIMACION.LINEAL(valores_y; valores_x; VERDADERO; VERDADERO) para a, b, Da, Db
#   - barras de error verticales (DE_B = sensibilidad del visor); f se toma
#     exacta (la longitud de onda la da el guion), sin barra horizontal
#
# Lo llama codigo/p13_calculos.py al final; no hace falta ejecutarlo a mano.
# Entrada : datos/p13-procesados.csv (ensayo, f, E, dE)
# Salida  : datos/p13-graficas.xlsx         una hoja por ensayo con datos, ajuste y grafica
#           figuras/p13-regresion-1.png     E_B frente a f, ensayo 1 (sin diafragma)
#           figuras/p13-regresion-2.png     E_B frente a f, ensayo 2 (con diafragma)
#           datos/p13-linest.csv            resultado de ESTIMACION.LINEAL (para comprobar)
#
# Las imagenes se exportan con Chart.Export (PNG), que NO usa la impresora.
# Este .ps1 se guarda en UTF-8 CON BOM a proposito (Windows PowerShell 5.1).
param([Parameter(Mandatory = $true)][string]$Base)

$ErrorActionPreference = 'Stop'
$inv = [Globalization.CultureInfo]::InvariantCulture
function D([string]$s) { [double]::Parse($s, $inv) }

$csv  = Join-Path $Base 'datos\p13-procesados.csv'
$xlsx = Join-Path $Base 'datos\p13-graficas.xlsx'
$lin  = Join-Path $Base 'datos\p13-linest.csv'

$todas = @(Import-Csv $csv)
$ensayos = @($todas | ForEach-Object { $_.ensayo } | Sort-Object -Unique)
if ($ensayos.Count -eq 0) { throw "p13-procesados.csv no tiene datos" }

# Constantes de Excel
$xlXYScatter = -4169; $xlLinear = -4132; $xlCategory = 1; $xlValue = 2; $xlBottom = -4107
$xlY = 1; $xlBoth = 1; $xlCustom = -4114; $xlMarkerCircle = 8; $xlWorkbook = 51
$rojo = 255; $azul = 12611584   # colores en BGR
$titulos = @{ '1' = 'Ensayo 1 (sin diafragma): energía de frenado frente a frecuencia';
              '2' = 'Ensayo 2 (con diafragma): energía de frenado frente a frecuencia' }

function New-GraficaRegresion($ws, [string]$k, [double]$Esc, [double]$x, [double]$y, $r) {
    $co = $ws.ChartObjects().Add($x, $y, [double](430 * $Esc), [double](260 * $Esc))
    $ch = $co.Chart
    $ch.ChartType = $xlXYScatter
    while ($ch.SeriesCollection().Count -gt 0) { $ch.SeriesCollection(1).Delete() }
    $ch.ChartArea.Font.Name = 'Times New Roman'
    $ch.ChartArea.Font.Size = [double](9 * $Esc)
    $ch.ChartArea.Format.Line.Visible = 0
    $ch.HasTitle = $true
    $ch.ChartTitle.Text = $titulos[$k]
    $ch.ChartTitle.Font.Size = [double](11 * $Esc)
    $ch.ChartTitle.Font.Bold = $true
    $ejes = @(@($xlCategory, 'Frecuencia, f (10^14 Hz)'), @($xlValue, 'Energía de frenado, E_B (eV)'))
    foreach ($par in $ejes) {
        $ax = $ch.Axes($par[0])
        $ax.HasTitle = $true
        $ax.AxisTitle.Text = $par[1]
        $ax.HasMajorGridlines = $true
        $ax.MajorGridlines.Format.Line.Weight = [double](0.75 * $Esc)
        $ax.Format.Line.Weight = [double](0.75 * $Esc)
    }
    # "10^14": el 14 como superindice
    $t = $ch.Axes($xlCategory).AxisTitle
    $p = $t.Text.IndexOf('^')
    $t.Characters($p + 1, 1).Delete() | Out-Null
    $t.Characters($p + 1, 2).Font.Superscript = $true
    # "E_B": la B como subindice
    $t = $ch.Axes($xlValue).AxisTitle
    $p = $t.Text.IndexOf('_')
    $t.Characters($p + 1, 1).Delete() | Out-Null
    $t.Characters($p + 1, 1).Font.Subscript = $true
    $ch.Axes($xlCategory).TickLabels.NumberFormatLocal = '0' + $script:dec + '0'
    $ch.Axes($xlValue).TickLabels.NumberFormatLocal = '0' + $script:dec + '0'
    $ch.HasLegend = $true
    $ch.Legend.Position = $xlBottom

    $s = $ch.SeriesCollection().NewSeries()
    $s.Name = 'Datos experimentales'
    $s.XValues = $r.f; $s.Values = $r.E
    $s.ChartType = $xlXYScatter
    $s.MarkerStyle = $xlMarkerCircle
    $s.MarkerSize = [int][math]::Min(72, [math]::Round(5 * $Esc))
    $s.MarkerBackgroundColor = $azul
    $s.MarkerForegroundColor = $azul
    $s.Format.Line.Visible = 0          # sin unir los puntos
    [void]$s.ErrorBar($xlY, $xlBoth, $xlCustom, $r.dE, $r.dE)
    try { $s.ErrorBars.Format.Line.Weight = [double](0.75 * $Esc) } catch { }

    $tl = $s.Trendlines().Add($xlLinear)
    $tl.Name = 'Ajuste lineal (y = a x + b)'
    $tl.DisplayEquation = $true
    $tl.DisplayRSquared = $true
    $tl.Format.Line.ForeColor.RGB = $rojo
    $tl.Format.Line.Weight = [double](1.5 * $Esc)
    $tl.DataLabel.NumberFormatLocal = '0' + $script:dec + '0000'
    $tl.DataLabel.Font.Size = [double](10 * $Esc)
    $tl.DataLabel.Font.Bold = $true

    # Escala adecuada al rango de datos (guia: escalas uniformes y adecuadas)
    $ax = $ch.Axes($xlCategory)
    $ax.MinimumScale = [double]4.5; $ax.MaximumScale = [double]7.5; $ax.MajorUnit = [double]0.5
    $ch.Axes($xlValue).MinimumScale = [double]0
    # Ecuacion y R2 AL LADO de la grafica (fuera del area de trazado), para
    # que no queden encima de la cuadricula: se estrecha el area de trazado
    # y la etiqueta va en el hueco de la derecha.
    $pa = $ch.PlotArea
    $hueco = [double](125 * $Esc)
    $pa.Width = [double]($ch.ChartArea.Width - $pa.Left - $hueco)
    $dl = $tl.DataLabel
    $dl.Left = [double]($pa.Left + $pa.Width + 8 * $Esc)
    $dl.Top  = [double]($pa.InsideTop + 0.05 * $pa.InsideHeight)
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
    while ($wb.Worksheets.Count -lt $ensayos.Count) { [void]$wb.Worksheets.Add([Type]::Missing, $wb.Worksheets.Item($wb.Worksheets.Count)) }
    $salida = @('ensayo,a,da,b,db,R2')
    $hojas = @{}
    for ($e = 0; $e -lt $ensayos.Count; $e++) {
        $k = [string]$ensayos[$e]
        $filas = @($todas | Where-Object { $_.ensayo -eq $k })
        $N = $filas.Count
        $ws = $wb.Worksheets.Item($e + 1)
        $ws.Name = "Ensayo $k"
        $hojas[$k] = $ws
        # Datos: x e y en dos columnas contiguas, cabeceras con magnitud y unidades
        $cab = @('f (10^14 Hz)', 'E_B (eV)', 'ΔE_B (eV)')
        for ($c = 0; $c -lt 3; $c++) { $ws.Cells.Item(1, $c + 1).Value2 = $cab[$c] }
        for ($i = 0; $i -lt $N; $i++) {
            $ws.Cells.Item($i + 2, 1).Formula = [string]$filas[$i].f
            $ws.Cells.Item($i + 2, 2).Formula = [string]$filas[$i].E
            $ws.Cells.Item($i + 2, 3).Formula = [string]$filas[$i].dE
        }
        $u = $N + 1
        # ESTIMACION.LINEAL (seccion 7 del tutorial)
        $ws.Range('F1').Value2 = 'ESTIMACION.LINEAL(E_B; f; VERDADERO; VERDADERO)'
        $ws.Range('F2').Value2 = 'a  (eV/10^14 Hz)'; $ws.Range('G2').Value2 = 'b  (eV)'
        $ws.Range('E3').Value2 = 'valor';      $ws.Range('E4').Value2 = 'error'
        $ws.Range('E5').Value2 = 'R2 | s_y';  $ws.Range('E6').Value2 = 'F | gl'
        $ws.Range('E7').Value2 = 'SCreg | SCres'
        for ($f = 1; $f -le 5; $f++) {
            for ($c = 1; $c -le 2; $c++) {
                $ws.Cells.Item($f + 2, $c + 5).Formula = "=INDEX(LINEST(B2:B$u,A2:A$u,TRUE,TRUE),$f,$c)"
            }
        }
        $ws.Range('E9').Value2  = 'h = a·1e-14·e (J·s)';  $ws.Range('F9').Formula  = '=F3*1E-14*1.602176634E-19'
        $ws.Range('E10').Value2 = 'Δh (J·s)';             $ws.Range('F10').Formula = '=F4*1E-14*1.602176634E-19'
        $ws.Range('E11').Value2 = 'φ = -b (eV)';          $ws.Range('F11').Formula = '=-G3'
        $ws.Range('E12').Value2 = 'Δφ = Δb (eV)';         $ws.Range('F12').Formula = '=G4'
        $ws.Range('E13').Value2 = 'λ0 = c·a/(-b)·1e-14 (nm)'; $ws.Range('F13').Formula = '=299792458/(-G3/F3*1E14)*1E9'
        $xl.Calculate()
        $rngs = @{ f = $ws.Range("A2:A$u"); E = $ws.Range("B2:B$u"); dE = $ws.Range("C2:C$u") }
        [void](New-GraficaRegresion $ws $k 1 20 220 $rngs)
        $ws.Columns('A:G').AutoFit() | Out-Null
        $vals = foreach ($cel in 'F3', 'F4', 'G3', 'G4', 'F5') { ([double]$ws.Range($cel).Value2).ToString('R', $inv) }
        $salida += "$k," + ($vals -join ',')
    }
    $wb.Worksheets.Item(1).Activate()
    if (Test-Path $xlsx) { Remove-Item $xlsx -Force }
    $wb.SaveAs($xlsx, $xlWorkbook)

    # Graficas para el informe (al triple) -> PNG, sin pasar por impresora
    foreach ($k in $hojas.Keys) {
        $ws = $hojas[$k]
        $u = @($todas | Where-Object { $_.ensayo -eq $k }).Count + 1
        $rngs = @{ f = $ws.Range("A2:A$u"); E = $ws.Range("B2:B$u"); dE = $ws.Range("C2:C$u") }
        Export-Png (New-GraficaRegresion $ws $k 3 20 1200 $rngs) (Join-Path $Base "figuras\p13-regresion-$k.png")
    }
    ($salida -join "`n") | Set-Content -Path $lin -Encoding ASCII
    $wb.Close($false)
    Write-Output ("Excel: generado datos\p13-graficas.xlsx y figuras\p13-regresion-{" + ($ensayos -join ',') + "}.png")
}
finally {
    $xl.Quit()
    [void][Runtime.InteropServices.Marshal]::ReleaseComObject($xl)
    [GC]::Collect(); [GC]::WaitForPendingFinalizers()
}
