<?php

namespace App\Exports\User;

use App\Models\Cotizacion;
use App\Models\Empresa;
use App\Models\OpcionCategoria;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CotizacionesExport implements FromCollection, WithEvents, WithColumnWidths
{
    protected int $cotizacionId;

    public function __construct(int $cotizacionId)
    {
        $this->cotizacionId = $cotizacionId;
    }

    public function collection()
    {
        return collect(array_fill(0, 100, []));
    }

    public function columnWidths(): array
    {
        return [
            'A' => 2,
            'B' => 8,
            'C' => 8,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 8,
            'H' => 8,
            'I' => 12,
            'J' => 12,
            'K' => 12,
            'L' => 12,
            'M' => 12,
            'N' => 12,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // Obtener datos de la empresa
                $empresa = Empresa::first();
                $ciudadEmpresa = $empresa->titulo_principal2 ?? "-";
                $cotizacion = Cotizacion::with([
                    'detalles.producto',
                    'detalles.fotos',
                ])
                    ->where('usuario_id', Auth::id())
                    ->findOrFail($this->cotizacionId);

                /* =====================================================
                 * RECUADRO 1: TÍTULO Y FECHA
                 * ===================================================== */
                $sheet->mergeCells('B2:N4');
                $sheet->setCellValue(
                    'B2',
                    ($empresa->titulo_principal ?? "-") . "\n" .
                        "{$ciudadEmpresa}, " . $cotizacion->created_at->format('d \\d\\e F \\d\\e Y')
                );

                $sheet->getRowDimension(2)->setRowHeight(20);
                $sheet->getRowDimension(3)->setRowHeight(20);
                $sheet->getRowDimension(4)->setRowHeight(20);

                $sheet->getStyle('B2:N4')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 13],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => 'E5E7EB'],
                    ],
                    'borders' => [
                        'outline' => [
                            'borderStyle' => Border::BORDER_THICK,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                /* =====================================================
                 * RECUADRO 2: INFORMACIÓN CLIENTE + LOGO (B6:N11)
                 * ===================================================== */
                $sheet->getRowDimension(5)->setRowHeight(4);

                // Recuadro completo con borde B6:N11
                $sheet->getStyle('B6:N11')->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => 'F3F4F6'],
                    ],
                    'borders' => [
                        'outline' => [
                            'borderStyle' => Border::BORDER_THICK,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                // Alturas de filas del cliente
                foreach ([6, 7, 8, 9, 10, 11] as $r) {
                    $sheet->getRowDimension($r)->setRowHeight(22);
                }

                // LADO IZQUIERDO - Información del cliente
                $sheet->setCellValue('C7', 'Cliente:');
                $sheet->mergeCells('D7:H7');
                $sheet->setCellValue('D7', $cotizacion->nombre_cliente);

                $sheet->setCellValue('C8', 'Teléfono:');
                $sheet->mergeCells('D8:H8');
                $sheet->setCellValue('D8', $cotizacion->telefono_cliente ?? '—');

                $sheet->setCellValue('C9', 'Correo:');
                $sheet->mergeCells('D9:H9');
                $sheet->setCellValue('D9', $cotizacion->correo_cliente ?? '—');

                $sheet->setCellValue('C10', 'Dirección:');
                $sheet->mergeCells('D10:H10');
                $sheet->setCellValue('D10', $cotizacion->direccion_cliente ?? '—');

                // Estilos para etiquetas del cliente
                $sheet->getStyle('C7:C10')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Estilos para valores del cliente
                $sheet->getStyle('D7:H11')->applyFromArray([
                    'font' => ['size' => 11],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => false,
                    ],
                ]);

                // LADO DERECHO - Logo dinámico
                if ($empresa && $empresa->logo_empresa) {
                    $logoPath = storage_path('app/public/' . $empresa->logo_empresa);
                    if (file_exists($logoPath)) {
                        $logo = new Drawing();
                        $logo->setName('Logo');
                        $logo->setPath($logoPath);
                        $logo->setWidth(90);
                        $logo->setHeight(90);
                        $logo->setResizeProportional(true);
                        $logo->setCoordinates('I7');
                        $logo->setOffsetX(10);
                        $logo->setOffsetY(15);
                        $logo->setWorksheet($sheet);
                    }
                }

                // NIT y CEL dinámicos
                $sheet->mergeCells('K8:N9');
                $nitEmpresa = $empresa->nit_empresa ?? 'N/A';
                $celEmpresa = $empresa->numero_empresa ?? 'N/A';
                $sheet->setCellValue('K8', "NIT: {$nitEmpresa}\nCel: {$celEmpresa}");

                $sheet->getStyle('K8:N9')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                /* =====================================================
                 * RECUADRO 3: LISTA DE PRODUCTOS (DESDE B12)
                 * ===================================================== */
                $sheet->mergeCells('B12:N12');
                $sheet->setCellValue('B12', 'LISTA DE PRODUCTOS');
                $sheet->getRowDimension(12)->setRowHeight(30);

                $sheet->getStyle('B12:N12')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => '374151'],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THICK,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                /* =====================================================
                 * ENCABEZADO TABLA PRODUCTOS
                 * ===================================================== */
                $sheet->mergeCells('B13:C13');
                $sheet->mergeCells('D13:F13');
                $sheet->mergeCells('G13:H13');
                $sheet->mergeCells('I13:L13');
                $sheet->mergeCells('M13:N13');

                $sheet->setCellValue('B13', 'Nro');
                $sheet->setCellValue('D13', 'Producto');
                $sheet->setCellValue('G13', 'Cant');
                $sheet->setCellValue('I13', 'Características');
                $sheet->setCellValue('M13', 'Precio');

                $sheet->getRowDimension(13)->setRowHeight(25);

                $sheet->getStyle('B13:N13')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => 'D1D5DB'],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_MEDIUM,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                /* =====================================================
                 * PRODUCTOS
                 * ===================================================== */
                $row = 14;
                $nro = 1;

                foreach ($cotizacion->detalles as $detalle) {

                    $sheet->mergeCells("B{$row}:C{$row}");
                    $sheet->mergeCells("D{$row}:F{$row}");
                    $sheet->mergeCells("G{$row}:H{$row}");
                    $sheet->mergeCells("I{$row}:L{$row}");
                    $sheet->mergeCells("M{$row}:N{$row}");

                    $sheet->getRowDimension($row)->setRowHeight(120);

                    $sheet->setCellValue("B{$row}", $nro++);
                    $sheet->setCellValue("D{$row}", $detalle->producto->nombre ?? '—');
                    $sheet->setCellValue("G{$row}", $detalle->cantidad);
                    $sheet->setCellValue("I{$row}", $this->buildOpciones($detalle));
                    $sheet->setCellValue("M{$row}", $detalle->precio ?? 0);

                    $sheet->getStyle("B{$row}:N{$row}")->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'color' => ['rgb' => 'FFFFFF'],
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => '000000'],
                            ],
                        ],
                        'alignment' => [
                            'wrapText' => true,
                        ],
                    ]);

                    $sheet->getStyle("M{$row}:N{$row}")->getNumberFormat()
                        ->setFormatCode('"$" #,##0');

                    $sheet->getStyle("B{$row}:C{$row}")->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    $sheet->getStyle("G{$row}:H{$row}")->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    $sheet->getStyle("D{$row}:F{$row}")->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                        ->setVertical(Alignment::VERTICAL_TOP);

                    $sheet->getStyle("I{$row}:L{$row}")->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                        ->setVertical(Alignment::VERTICAL_TOP);

                    $sheet->getStyle("M{$row}:N{$row}")->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT)
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    // IMÁGENES
                    $numFotos = $detalle->fotos->count();
                    if ($numFotos > 0) {
                        $anchoImagen = 70;
                        $altoImagen = 70;
                        $separacion = 70;
                        $offsetYBase = 20;

                        foreach ($detalle->fotos as $i => $foto) {
                            $path = storage_path('app/public/' . $foto->ruta);
                            if (file_exists($path)) {
                                $offsetX = 15 + ($i * ($anchoImagen + $separacion));
                                $offsetY = $offsetYBase + (floor($i / 2) * ($altoImagen + $separacion));

                                $img = new Drawing();
                                $img->setPath($path);
                                $img->setWidth($anchoImagen);
                                $img->setHeight($altoImagen);
                                $img->setResizeProportional(false);
                                $img->setCoordinates("D{$row}");
                                $img->setOffsetX($offsetX);
                                $img->setOffsetY($offsetY);
                                $img->setWorksheet($sheet);
                            }
                        }
                    }
                    $row++;
                }

                /* =====================================================
                 * TOTAL
                 * ===================================================== */
                $sheet->mergeCells("I{$row}:L{$row}");
                $sheet->mergeCells("M{$row}:N{$row}");

                $sheet->setCellValue("I{$row}", 'TOTAL');
                $sheet->setCellValue("M{$row}", $cotizacion->total ?? 0);
                $sheet->getRowDimension($row)->setRowHeight(30);

                $sheet->getStyle("I{$row}:N{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 13],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => 'E5E7EB'],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THICK,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                $sheet->getStyle("M{$row}:N{$row}")->getNumberFormat()
                    ->setFormatCode('"$" #,##0');

                $sheet->getStyle("I{$row}:L{$row}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("M{$row}:N{$row}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $row++;

                /* =====================================================
                 * RECUADRO 4: FORMAS DE PAGO + REDES SOCIALES
                 * ===================================================== */
                $row += 1;

                $sheet->mergeCells("B{$row}:G" . ($row + 6));
                
                // Texto de formas de pago dinámico (si quieres, puedes agregar campos en la BD)
                $textoPago = $empresa->descripcion ?? "-";

                $sheet->setCellValue("B{$row}", $textoPago);

                foreach (range($row, $row + 6) as $r) {
                    $sheet->getRowDimension($r)->setRowHeight(20);
                }

                // Redes sociales dinámicas
                $instagram = $empresa->instagram_empresa ?? '';
                $facebook = $empresa->facebook_empresa ?? '';
                $tiktok = $empresa->tiktok_empresa ?? '';
                
                $redesSociales = "📷 Instagram  |  📘 Facebook  |  🎵 TikTok\n\n";
                
                // Construir el texto de redes según lo disponible
                $redes = [];
                if ($instagram) $redes[] = "{$instagram}";
                if ($facebook && !$instagram) $redes[] = "{$facebook}";
                if ($tiktok && !$instagram && !$facebook) $redes[] = "{$tiktok}";
                
                $redesSociales .= !empty($redes) ? implode(' | ', $redes) : 'empresa';

                $sheet->mergeCells("H{$row}:N" . ($row + 3));
                $sheet->setCellValue("H{$row}", $redesSociales);

                // Correo dinámico
                $correoEmpresa = $empresa->correo_empresa ?? 'info@empresa.com';
                $sheet->mergeCells("H" . ($row + 4) . ":N" . ($row + 6));
                $sheet->setCellValue("H" . ($row + 4), "📧  {$correoEmpresa}");

                $sheet->getStyle("B{$row}:N" . ($row + 6))->applyFromArray([
                    'font' => ['size' => 10],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_TOP,
                        'wrapText' => true,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => 'F9FAFB'],
                    ],
                    'borders' => [
                        'outline' => [
                            'borderStyle' => Border::BORDER_THICK,
                            'color' => ['rgb' => '000000'],
                        ],
                        'vertical' => [
                            'borderStyle' => Border::BORDER_MEDIUM,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                $sheet->getStyle("H{$row}:N" . ($row + 3))->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                $sheet->getStyle("H" . ($row + 4) . ":N" . ($row + 6))->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'top' => [
                            'borderStyle' => Border::BORDER_MEDIUM,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                $row += 7;

                /* =====================================================
                 * RECUADRO 5: FIRMAS DINÁMICAS
                 * ===================================================== */
                $sheet->mergeCells("B{$row}:N" . ($row + 3));

                $representante1 = $empresa->representante_1 ?? 'Representante 1';
                $representante2 = $empresa->representante_2 ?? 'Representante 2';
                
                $textoFirmas = "Cordialmente,\n\n" .
                    "{$representante1}          {$representante2}";

                $sheet->setCellValue("B{$row}", $textoFirmas);

                foreach (range($row, $row + 3) as $r) {
                    $sheet->getRowDimension($r)->setRowHeight(22);
                }

                $sheet->getStyle("B{$row}:N" . ($row + 3))->applyFromArray([
                    'font' => ['size' => 11],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => 'E5E7EB'],
                    ],
                    'borders' => [
                        'outline' => [
                            'borderStyle' => Border::BORDER_THICK,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);
            },
        ];
    }

    private function buildOpciones($detalle): string
    {
        $resultado = [];
        $opcionesGuardadas = $detalle->opciones_seleccionadas;

        if (is_array($opcionesGuardadas)) {
            foreach ($opcionesGuardadas as $categoriaId => $valor) {
                if (is_array($valor)) {
                    $opciones = OpcionCategoria::whereIn('id', $valor)->get();
                    foreach ($opciones as $op) {
                        $resultado[$op->categoria->nombre][] = $op->nombre;
                    }
                } elseif ($valor) {
                    $op = OpcionCategoria::find($valor);
                    if ($op) {
                        $resultado[$op->categoria->nombre] = $op->nombre;
                    }
                }
            }
        }

        foreach ($resultado as $k => $v) {
            if (is_array($v)) {
                $resultado[$k] = implode(', ', $v);
            }
        }

        return collect($resultado)
            ->map(fn($v, $k) => "{$k}: {$v}")
            ->implode("\n");
    }
}