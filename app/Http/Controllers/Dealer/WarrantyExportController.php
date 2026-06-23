<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use App\Models\WarrantyRegistration;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WarrantyExportController extends Controller
{
    public function excel(Request $request): StreamedResponse
    {
        $dealer = $request->user();
        $warranties = $this->filteredQuery($request)->get();

        return response()->streamDownload(function () use ($warranties): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Warranty ID',
                'Product Name',
                'Serial Number',
                'Model Number',
                'Customer Name',
                'Customer Mobile',
                'Customer Email',
                'Purchase Date',
                'Warranty Start',
                'Warranty End',
                'Status',
                'Notes',
            ]);

            foreach ($warranties as $warranty) {
                fputcsv($handle, [
                    $warranty->warranty_id,
                    $warranty->product_name,
                    $warranty->product_serial_number,
                    $warranty->model_number,
                    $warranty->customer_name,
                    $warranty->customer_mobile_number,
                    $warranty->customer_email,
                    optional($warranty->purchase_date)->format('Y-m-d'),
                    optional($warranty->warranty_start_date)->format('Y-m-d'),
                    optional($warranty->warranty_end_date)->format('Y-m-d'),
                    $warranty->status,
                    $warranty->notes,
                ]);
            }

            fclose($handle);
        }, 'dealer-warranties-' . $dealer->id . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function pdf(Request $request)
    {
        $dealer = $request->user();
        $warranties = $this->filteredQuery($request)->get();

        return response()->view('Dealer.warranties.print', [
            'dealer' => $dealer,
            'warranties' => $warranties,
            'generatedAt' => now(),
        ]);
    }

    protected function filteredQuery(Request $request)
    {
        $dealer = $request->user();
        $search = trim((string) $request->string('search'));
        $status = (string) $request->string('status', 'all');
        $sort = (string) $request->string('sort', 'desc');

        $query = WarrantyRegistration::query()->where('dealer_id', $dealer->id);

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('warranty_id', 'like', '%' . $search . '%')
                    ->orWhere('product_name', 'like', '%' . $search . '%')
                    ->orWhere('customer_name', 'like', '%' . $search . '%');
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', $sort === 'asc' ? 'asc' : 'desc');
    }
}
