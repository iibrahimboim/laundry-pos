<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ActivityLogController extends Controller
{
    private const TABLE_COLUMNS = [
        'activity_logs.id',
        'activity_logs.user_id',
        'activity_logs.activity',
        'activity_logs.description',
        'activity_logs.subject_type',
        'activity_logs.subject_id',
        'activity_logs.created_at',
    ];

    public function index()
    {
        $users = User::query()
            ->select(['id', 'name', 'role'])
            ->whereIn('role', ['admin', 'cashier'])
            ->orderBy('name')
            ->get();

        return view('activity-logs.index', compact('users'));
    }

    public function data(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'activity' => ['nullable', 'string', 'max:100'],
        ], [
            'date_from.date' => 'Tanggal mulai tidak valid.',
            'date_to.date' => 'Tanggal selesai tidak valid.',
            'user_id.integer' => 'Pengguna tidak valid.',
            'user_id.exists' => 'Pengguna yang dipilih tidak ditemukan.',
            'activity.max' => 'Kode aktivitas maksimal 100 karakter.',
        ]);

        $query = ActivityLog::with('user:id,name')
            ->select(self::TABLE_COLUMNS);

        if (! empty($validated['date_from'])) {
            $query->where('activity_logs.created_at', '>=', Carbon::parse($validated['date_from'])->startOfDay());
        }

        if (! empty($validated['date_to'])) {
            $query->where('activity_logs.created_at', '<=', Carbon::parse($validated['date_to'])->endOfDay());
        }

        if (! empty($validated['user_id'])) {
            $query->where('activity_logs.user_id', (int) $validated['user_id']);
        }

        if (! empty($validated['activity'])) {
            $query->where('activity_logs.activity', $validated['activity']);
        }

        if (! $request->filled('order')) {
            $query->orderByDesc('activity_logs.created_at')
                ->orderByDesc('activity_logs.id');
        }

        $actorFilter = function ($query, $keyword) {
            $query->whereHas('user', function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%");
            });
        };

        $actorOrder = function ($query, $order) {
            $direction = strtolower((string) $order) === 'asc' ? 'asc' : 'desc';
            $query->leftJoin('users', 'users.id', '=', 'activity_logs.user_id')
                ->orderBy('users.name', $direction)
                ->select(self::TABLE_COLUMNS);
        };

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('actor_name', function (ActivityLog $log) {
                return $log->user?->name ?? 'Sistem';
            })
            ->editColumn('subject_type', function (ActivityLog $log) {
                return $log->subject_type ?? '-';
            })
            ->editColumn('subject_id', function (ActivityLog $log) {
                return $log->subject_id ?? '-';
            })
            ->editColumn('created_at', function (ActivityLog $log) {
                return $log->created_at?->format('d M Y H:i:s') ?? '-';
            })
            ->filterColumn('user.name', $actorFilter)
            ->filterColumn('actor_name', $actorFilter)
            ->orderColumn('user.name', $actorOrder)
            ->orderColumn('actor_name', $actorOrder)
            ->orderColumn('created_at', function ($query, $order) {
                $direction = strtolower((string) $order) === 'asc' ? 'asc' : 'desc';
                $query->orderBy('activity_logs.created_at', $direction)
                    ->orderBy('activity_logs.id', $direction);
            })
            ->filter(function ($query) use ($request) {
                $keyword = $request->input('search.value');
                if (is_string($keyword) && $keyword !== '' && ! $request->has('columns')) {
                    $like = '%' . $keyword . '%';
                    $query->where(function ($q) use ($like) {
                        $q->where('activity_logs.activity', 'like', $like)
                            ->orWhere('activity_logs.description', 'like', $like)
                            ->orWhere('activity_logs.subject_type', 'like', $like)
                            ->orWhere('activity_logs.subject_id', 'like', $like)
                            ->orWhereHas('user', function ($uq) use ($like) {
                                $uq->where('name', 'like', $like);
                            });
                    });
                }
            }, true)
            ->whitelist([
                'id',
                'actor_name',
                'user.name',
                'activity',
                'description',
                'subject_type',
                'subject_id',
                'created_at',
            ])
            ->only([
                'DT_RowIndex',
                'id',
                'actor_name',
                'activity',
                'description',
                'subject_type',
                'subject_id',
                'created_at',
            ])
            ->rawColumns([])
            ->toJson();
    }

    public function show(ActivityLog $activityLog)
    {
        $activityLog->load('user:id,name,email');

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $activityLog->id,
                'actor_name' => $activityLog->user?->name,
                'actor_email' => $activityLog->user?->email,
                'activity' => $activityLog->activity,
                'description' => $activityLog->description,
                'subject_type' => $activityLog->subject_type,
                'subject_id' => $activityLog->subject_id,
                'old_values' => $activityLog->old_values,
                'new_values' => $activityLog->new_values,
                'created_at' => $activityLog->created_at?->format('d M Y H:i:s'),
            ],
        ]);
    }
}
