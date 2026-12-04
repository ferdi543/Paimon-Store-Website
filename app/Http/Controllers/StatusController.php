<?php

namespace App\Http\Controllers;

use App\Services\WorkProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatusController extends Controller
{

    public function index(Request $request, WorkProgressService $progress): View|JsonResponse
    {
        $snapshot = $progress->buildPublicSnapshot();

        if ($request->expectsJson() || ! view()->exists('status.index')) {
            return response()->json($snapshot);
        }

        $invoice = trim((string) $request->query('invoice', ''));
        $lookup = $invoice !== '' ? $progress->lookupByInvoice($invoice) : null;

        return view('status.index', $snapshot + [
            'searched' => $invoice,
            'lookup' => $lookup,
        ]);
    }

    public function feed(WorkProgressService $progress): JsonResponse
    {
        return response()->json($progress->buildPublicSnapshot());
    }
}
