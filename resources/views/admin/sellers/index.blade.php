@extends('layouts.admin')

@section('title', 'إدارة البائعين')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">إدارة البائعين</h1>
    <p class="text-gray-600">عرض وإدارة جميع البائعين المسجلين في الموقع</p>
</div>

<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الاسم</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">البريد الإلكتروني</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">رقم الهاتف</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عدد السيارات</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاريخ التسجيل</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($sellers as $seller)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-600">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-800">{{ $seller->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $seller->email }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $seller->phone ?? 'غير متوفر' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $seller->cars_count ?? 0 }}</td>
                        <td class="px-6 py-4">
                            @if($seller->is_active)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">نشط</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">موقوف</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">{{ $seller->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4">
                            @if($seller->is_active)
                                <form action="{{ route('admin.sellers.deactivate', $seller->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-yellow-600 hover:text-yellow-800 ml-3" title="إيقاف">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.sellers.activate', $seller->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800 ml-3" title="تفعيل">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.sellers.destroy', $seller->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذا البائع؟ سيتم حذف جميع سياراته أيضاً.')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-200">
        {{ $sellers->links() }}
    </div>
</div>
@endsection
