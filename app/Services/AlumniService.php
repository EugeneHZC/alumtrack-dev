<?php

namespace App\Services;

use App\Constants\AppConstants;
use App\Models\AlumniConnect;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Illuminate\Pagination\Paginator;

class AlumniService
{
    private const DATA_PER_PAGE = 30;

    private function alumniQuery(?string $search = null): Builder
    {
        return User::whereHas('institutionRoles', function ($query) {
            $query->where('name', 'alumni');
        })
            ->with('employments', function ($query) {
                $query->orderByRaw('end_year IS NULL DESC')
                    ->orderByDesc('end_year')
                    ->limit(1);
            })
            ->when(isset($search), function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
    }

    public function getAllAlumni(?string $search = null): Paginator
    {
        return $this->alumniQuery($search)
            ->with('receivedConnects')
            ->simplePaginate($this::DATA_PER_PAGE);
    }

    public function getReceivedConnects(int $userId, ?string $search = null): Paginator
    {
        return $this->alumniQuery($search)
            ->withWhereHas('requestedConnects', function ($query) use ($userId) {
                $query->where('connect_status', AppConstants::CONNECT_STATUS['PENDING'])
                    ->where('recipient_id', $userId);
            })
            ->simplePaginate($this::DATA_PER_PAGE);
    }

    public function connect(int $requesterId, int $recipientId)
    {
        $alumniConnect = AlumniConnect::where('requester_id', $requesterId)
            ->where('recipient_id', $recipientId)
            ->first();

        if ($alumniConnect) {
            $alumniConnect->delete();
            return false;
        }

        AlumniConnect::create([
            'requester_id' => $requesterId,
            'recipient_id' => $recipientId,
            'connect_status' => AppConstants::CONNECT_STATUS['PENDING']
        ]);

        return true;
    }

    public function accept(int $requesterId, int $recipientId): void
    {
        $alumniConnect = AlumniConnect::where('recipient_id', $recipientId)
            ->where('requester_id', $requesterId)
            ->where('connect_status', AppConstants::CONNECT_STATUS['PENDING'])
            ->first();

        abort_if(!$alumniConnect, Response::HTTP_NOT_FOUND, 'Connect request not found.');

        $alumniConnect->update([
            'connect_status' => AppConstants::CONNECT_STATUS['ACCEPTED']
        ]);
    }

    public function reject(int $requesterId, int $recipientId): void
    {
        $alumniConnect = AlumniConnect::where('recipient_id', $recipientId)
            ->where('requester_id', $requesterId)
            ->first();

        abort_if(!$alumniConnect, Response::HTTP_NOT_FOUND, 'Connect request not found.');


        $alumniConnect->delete();
    }
}
