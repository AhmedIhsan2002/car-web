@extends('layouts.admin')

@section('title', 'إدارة العمولات')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">إدارة العمولات</h1>
    <p class="text-gray-600">عرض وإدارة عمولات البائعين</p>
</div>

<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السيارة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">البائع</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">سعر السيارة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">قيمة العمولة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاريخ البيع</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($commissions as $commission)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-600">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-800">{{ $commission->car->title ?? '' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $commission->seller->name ?? '' }}</td>
                       <td class="px-6 py-4 text-yellow-600 font-bold">{{ App\Helpers\CurrencyHelper::formatDollar($commission->amount) }}</td>
                        <td class="px-6 py-4 text-yellow-600 font-bold">{{ number_format($commission->amount) }} ريال</td>
                        <td class="px-6 py-4">
                            @if($commission->status == 'paid')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">مدفوعة</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">معلقة</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">{{ $commission->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4">
                            @if($commission->status == 'pending')
                                <form action="{{ route('admin.commissions.pay', $commission->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700"
                                            onclick="return confirm('هل أنت متأكد من تسديد هذه العمولة؟')">
                                        <i class="fas fa-money-bill-wave ml-1"></i> تسديد
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-sm">مدفوعة</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-200">
        {{ $commissions->links() }}
    </div>
</div>
@endsection
