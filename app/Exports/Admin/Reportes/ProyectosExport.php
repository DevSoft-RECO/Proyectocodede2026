<?php

namespace App\Exports\Admin\Reportes;

use App\Models\Proyecto;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ProyectosExport implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents
{
    protected $filtros;

    public function __construct($filtros = [])
    {
        $this->filtros = $filtros;
    }

    public function collection()
    {
        $query = Proyecto::with(['etapas.estadoEtapa', 'municipio', 'fondo', 'avales.estadoAval', 'avales.tipoAval']);

        if (!empty($this->filtros['municipio_id'])) {
            $query->where('municipio_id', $this->filtros['municipio_id']);
        }

        if (!empty($this->filtros['fondo_id'])) {
            $query->where('fondo_id', $this->filtros['fondo_id']);
        }

        if (!empty($this->filtros['anio'])) {
            $query->where('anio', $this->filtros['anio']);
        }

        $proyectos = $query->get();

        return $proyectos->map(function ($proyecto) {
            $ultimaEtapaValida = $proyecto->etapas
                ->whereNotNull('fecha_modificacion')
                ->where('estado_id', '!=', 4)
                ->sortByDesc('fecha_modificacion')
                ->first();

            // Avales por tipo corregido
            $educacion = $proyecto->avales->where('tipo_aval', 1)->first();
            $salud     = $proyecto->avales->where('tipo_aval', 2)->first();
            $civ       = $proyecto->avales->where('tipo_aval', 3)->first();
            $marn      = $proyecto->avales->where('tipo_aval', 4)->first();
            $conred    = $proyecto->avales->where('tipo_aval', 5)->first();

            return [
                'Expediente' => $proyecto->numero_expediente,
                'Título' => $proyecto->titulo,
                'Descripción' => $proyecto->descripcion,
                'Municipio' => $proyecto->municipio->nombre ?? 'N/A',
                'Fondo' => $proyecto->fondo->nombre ?? 'N/A',
                'Año' => $proyecto->anio,
                'Etapa actual' => $ultimaEtapaValida ? $ultimaEtapaValida->numero_etapa : 'N/A',
                'Estado etapa' => $ultimaEtapaValida && $ultimaEtapaValida->estadoEtapa ? $ultimaEtapaValida->estadoEtapa->nombre : 'N/A',
                'Observación etapa' => $ultimaEtapaValida ? ($ultimaEtapaValida->observacion ?? 'Sin observación') : 'N/A',
                'Educación' => ($educacion && $educacion->estadoAval->id != 1) ? $educacion->estadoAval->nombre : '',
                'Educación Observación' => ($educacion && $educacion->estadoAval->id != 1) ? ($educacion->observaciones ?? '') : '',

                'Salud' => ($salud && $salud->estadoAval->id != 1) ? $salud->estadoAval->nombre : '',
                'Salud Observación' => ($salud && $salud->estadoAval->id != 1) ? ($salud->observaciones ?? '') : '',

                'CIV' => ($civ && $civ->estadoAval->id != 1) ? $civ->estadoAval->nombre : '',
                'CIV Observación' => ($civ && $civ->estadoAval->id != 1) ? ($civ->observaciones ?? '') : '',

                'MARN' => ($marn && $marn->estadoAval->id != 1) ? $marn->estadoAval->nombre : '',
                'MARN Observación' => ($marn && $marn->estadoAval->id != 1) ? ($marn->observaciones ?? '') : '',

                'CONRED' => ($conred && $conred->estadoAval->id != 1) ? $conred->estadoAval->nombre : '',
                'CONRED Observación' => ($conred && $conred->estadoAval->id != 1) ? ($conred->observaciones ?? '') : '',
            ];
        });

    }

    public function headings(): array
    {
        return [
            // Primer fila vacía porque la fila 1 la llenaremos manualmente para los títulos fusionados

            [
                'SNIP',
                'Título',
                'Tipologia',
                'Municipio',
                'Fondo',
                'Año',
                'Etapa actual',
                'Estado Etapa',
                'Observación',
                'Educación',
                'Educación Observación',
                'Salud',
                'Salud Observación',
                'CIV',
                'CIV Observación',
                'MARN',
                'MARN Observación',
                'CONRED',
                'CONRED Observación',
            ]
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;
                $rowCount = $sheet->getHighestRow() + 1; // Ajustamos porque moveremos una fila abajo

                // Insertar nueva fila en A1 para títulos agrupados
                $sheet->insertNewRowBefore(1, 1);

                // Merge para títulos generales
                $sheet->mergeCells('A1:I1');
                $sheet->mergeCells('J1:S1');

                // Asignar textos
                $sheet->setCellValue('A1', 'Lista de Proyectos CodedeH');
                $sheet->setCellValue('J1', 'AVALES');

                // Estilo para títulos generales
                $sheet->getStyle('A1:I1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F81BD']],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                ]);

                $sheet->getStyle('J1:S1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0066c1']],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                ]);

                // Encabezados de columna (fila 2)
                $sheet->getStyle('A2:S2')->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D9E1F2']],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                ]);

                // Borde para toda la tabla
                $sheet->getStyle("A1:S{$rowCount}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                ]);

                // Pintar en gris celdas vacías de Avales (J3:S...)
                for ($row = 3; $row <= $rowCount; $row++) {
                    foreach (range('J', 'S') as $col) {
                        $cellValue = $sheet->getCell("{$col}{$row}")->getValue();
                        if ($cellValue === null || $cellValue === '') {
                            $sheet->getStyle("{$col}{$row}")->applyFromArray([
                                'fill' => [
                                    'fillType' => Fill::FILL_SOLID,
                                    'startColor' => ['rgb' => 'fabd6a'], // gris claro
                                ],
                            ]);
                        }
                    }
                }

                // Ajustar texto en todas las celdas
                $sheet->getStyle("A1:S{$rowCount}")->getAlignment()->setWrapText(true);
            },
        ];
    }


}
