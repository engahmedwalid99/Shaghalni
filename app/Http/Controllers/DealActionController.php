<?php

namespace App\Http\Controllers;

use App\Actions\Deals\ManageDealAction;
use App\Actions\Reviews\SubmitReviewAction;
use App\Http\Requests\ReviewRequest;
use App\Models\Deal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DealActionController extends Controller
{
    public function deliver(Request $request, Deal $deal, ManageDealAction $action): RedirectResponse
    {
        Gate::authorize('deliver', $deal);

        $action->requestDelivery($deal, $request->user(), $request->input('note'));

        return back()->with('status', 'تم إرسال طلب تسليم العمل بانتظار تأكيد العميل.');
    }

    public function confirm(Request $request, Deal $deal, ManageDealAction $action): RedirectResponse
    {
        Gate::authorize('confirmOrRevise', $deal);

        $action->confirmDelivery($deal, $request->user());

        return back()->with('status', 'تم تأكيد استلام العمل وإضافة الأرباح المعلّقة للمستقل.');
    }

    public function revisions(Request $request, Deal $deal, ManageDealAction $action): RedirectResponse
    {
        Gate::authorize('confirmOrRevise', $deal);

        $action->requestRevisions($deal, $request->user(), $request->input('note'));

        return back()->with('status', 'تم طلب تعديلات وإعادة الطلب للمستقل.');
    }

    public function requestCancel(Request $request, Deal $deal, ManageDealAction $action): RedirectResponse
    {
        Gate::authorize('cancel', $deal);

        $action->requestCancellation($deal, $request->user(), $request->input('note'));

        return back()->with('status', 'تم إرسال طلب إلغاء الصفقة بانتظار رد الطرف الآخر.');
    }

    public function approveCancel(Request $request, Deal $deal, ManageDealAction $action): RedirectResponse
    {
        Gate::authorize('cancel', $deal);

        $action->approveCancellation($deal, $request->user());

        return back()->with('status', 'تمت الموافقة على الإلغاء وإرجاع المبلغ لرصيد العميل داخل المنصة.');
    }

    public function rejectCancel(Request $request, Deal $deal, ManageDealAction $action): RedirectResponse
    {
        Gate::authorize('cancel', $deal);

        $action->rejectCancellation($deal, $request->user());

        return back()->with('status', 'تم رفض طلب الإلغاء وتبقى الصفقة نشطة.');
    }

    public function withdrawPending(Request $request, Deal $deal, ManageDealAction $action): RedirectResponse
    {
        Gate::authorize('view', $deal);

        $action->withdrawPendingAction($deal, $request->user());

        return back()->with('status', 'تم سحب الطلب المعلّق بنجاح.');
    }

    public function review(ReviewRequest $request, Deal $deal, SubmitReviewAction $action): RedirectResponse
    {
        Gate::authorize('review', $deal);

        $action->execute(
            $deal,
            $request->user(),
            (int) $request->validated('rating'),
            $request->validated('comment'),
        );

        return back()->with('status', 'شكرًا لك! تم حفظ تقييمك بنجاح.');
    }
}
