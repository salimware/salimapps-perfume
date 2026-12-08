<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PosShift;
use App\Models\User;
use App\Services\PosShiftService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class PosShiftController extends Controller
{
    public function __construct(
        private readonly PosShiftService $shiftService,
    ) {
    }

    /**
     * Ambil status shift kasir yang sedang login.
     */
    public function current(): JsonResponse
    {
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);
        $shift = $this->shiftService->getActiveShift($userId);

        if (!$shift) {
            return response()->json([
                'active' => false,
                'shift' => null,
            ]);
        }

        $summary = $this->shiftService->getShiftSummary((int) $shift->id);

        return response()->json([
            'active' => true,
            'shift' => [
                'id' => $shift->id,
                'shift_no' => $shift->shift_no,
                'opening_cash' => (float) $shift->opening_cash,
                'opened_at' => $shift->opened_at?->format('d M Y, H:i') ?? '-',
                'notes' => $shift->notes,
            ],
            'summary' => $summary,
        ]);
    }

    /**
     * Buka shift kasir baru.
     */
    public function open(Request $request): JsonResponse
    {
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);
        $openingCash = max(0.0, (float) $request->input('opening_cash', 0));
        $notes = $request->input('notes');

        try {
            $locationId = User::query()->where('user_id', $userId)->value('location_id');
            $shift = $this->shiftService->openShift(
                $userId,
                $openingCash,
                $notes,
                $locationId !== null ? (int) $locationId : null,
            );

            ActivityLog::record(
                'open_shift',
                'pos_shift',
                "Membuka shift kasir {$shift->shift_no} dengan modal awal Rp " . number_format($openingCash, 0, ',', '.'),
                null,
                $shift->toArray()
            );

            return response()->json([
                'success' => __('perfume.success_shift_opened'),
                'shift' => $shift,
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Tutup shift kasir aktif.
     */
    public function close(Request $request): JsonResponse
    {
        $shiftId = (int) $request->input('shift_id', 0);
        $actualCash = (float) $request->input('actual_cash', 0);
        $notes = $request->input('notes');

        if ($shiftId <= 0) {
            $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);
            $active = $this->shiftService->getActiveShift($userId);
            $shiftId = $active ? (int) $active->id : 0;
        }

        if ($shiftId <= 0) {
            return response()->json(['error' => 'Tidak ada shift aktif yang ditemukan.'], 422);
        }

        try {
            $shift = $this->shiftService->closeShift($shiftId, $actualCash, $notes);

            ActivityLog::record(
                'close_shift',
                'pos_shift',
                "Menutup shift kasir {$shift->shift_no}. Kas Fisik: Rp " . number_format($actualCash, 0, ',', '.') . ", Selisih: Rp " . number_format((float) $shift->cash_difference, 0, ',', '.'),
                null,
                $shift->toArray()
            );

            return response()->json([
                'success' => __('perfume.success_shift_closed'),
                'shift' => $shift,
                'difference' => (float) $shift->cash_difference,
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Ringkasan shift (untuk tampilan popup kasir).
     */
    public function summary(Request $request): JsonResponse
    {
        $shiftId = (int) $request->input('shift_id', 0);

        if ($shiftId <= 0) {
            $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);
            $active = $this->shiftService->getActiveShift($userId);
            $shiftId = $active ? (int) $active->id : 0;
        }

        if ($shiftId <= 0) {
            return response()->json(['error' => 'Tidak ada shift aktif.'], 404);
        }

        try {
            $summary = $this->shiftService->getShiftSummary($shiftId);
            return response()->json($summary);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
