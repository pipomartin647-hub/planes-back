<?php

namespace App\Exports;

use App\Models\Rol;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class CarreraExport implements FromView, WithEvents
{
    public function view(): View
    {
        $roles = Rol::orderBy('id')->get();
        return view('exports.roles', [
            'roles' => $roles
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getDelegate()->setAutoFilter('A2:C' . $event->sheet->getHighestRow());
            },
        ];
    }
}
