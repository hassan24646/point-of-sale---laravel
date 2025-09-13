<?php

namespace App\Filament\Pages;

use App\Models\Sale;
use Filament\Pages\Page;
use Barryvdh\DomPDF\Facade\Pdf;
use UnitEnum;
use BackedEnum;

class Invoice extends Page
{
    // Hide from navigation
    protected static ?string $navigationLabel = null;
    protected static UnitEnum|string|null $navigationGroup = null;
    protected static BackedEnum|string|null $navigationIcon = null;
    protected static bool $shouldRegisterNavigation = false; // <-- hide from navigation

    // Dynamic route parameter
    protected static ?string $slug = 'invoice/{record}';

    protected string $view = 'filament.pages.recipt';

    public Sale $record;
    public bool $autoDownload = false;

    public function mount($record)
    {

        $this->record = Sale::with('saleItems')->findOrFail($record);

        // Trigger auto download if requested
        if (request()->query('download') === '1') {
            $this->autoDownload = true;
        }
    }

    public function downloadPdf()
    {
        $pdf = Pdf::loadView('filament.pages.invoice-pdf', [
            'sale' => $this->record,
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'invoice-'.$this->record->id.'.pdf'
        );
    }

    protected function getViewData(): array
    {
        return [
            'sale' => $this->record,
            'autoDownload' => $this->autoDownload,
        ];
    }
}
