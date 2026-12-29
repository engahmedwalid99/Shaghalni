<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', ReportStatus::Open->value);

        $reports = Report::query()
            ->with([
                'reporter:id,name,email',
                'conversation.deal.project:id,title',
                'message:id,body',
            ])
            ->when($status !== 'all' && ReportStatus::tryFrom($status) !== null, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->cursorPaginate(20)
            ->withQueryString();

        return view('admin.reports.index', compact('reports', 'status'));
    }

    public function update(Request $request, Report $report, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(ReportStatus::class)],
            'admin_note' => ['nullable', 'string', 'max:1500'],
        ]);

        $status = ReportStatus::from((string) $validated['status']);

        $report->update([
            'status' => $status,
            'admin_note' => $validated['admin_note'] ?? null,
            'resolved_by' => $request->user()->id,
            'resolved_at' => in_array($status, [ReportStatus::Resolved, ReportStatus::Dismissed], true) ? now() : null,
        ]);

        $audit->log('admin.report_updated', $request->user(), $report, [
            'status' => $status->value,
        ]);

        return back()->with('status', 'تم تحديث حالة البلاغ.');
    }
}
