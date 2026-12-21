@extends('admin.app.dashboard')

@section('content')

<style>
  
:root {
    --primary: #4F46E5;
    --primary-dark: #4338CA;
    --primary-soft: #EEF2FF;

    --white: #FFFFFF;
    --border: #E5E7EB;

    --text-primary: #1F2937;
    --text-muted: #6B7280;
    --text-placeholder: #9CA3AF;

    --bg-soft: #F9FAFB;

    --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
    --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.08);

    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 16px;

    /* سازگاری با HTML فعلی */
    --metronic-dark: #1F2937;
    --metronic-text-dark: #6B7280;
    --metronic-border: #E5E7EB;
    --metronic-blue: #4F46E5;
}

/* کارت اصلی */
.derakhti-table-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    transition: box-shadow 0.3s ease;
    overflow: hidden;
    position: relative;
}

.derakhti-table-card:hover {
    box-shadow: var(--shadow-md);
}

/* هدر جدول */
.derakhti-table-header {
    background: var(--bg-soft);
    border-bottom: 1px solid var(--border);
}

.derakhti-table-header th {
    color: var(--text-muted);
    font-size: 12px;
    font-weight: 700;
    padding: 14px 16px;
    text-align: right;
    white-space: nowrap;
}

/* ردیف‌ها */
.derakhti-table-row {
    border-bottom: 1px solid var(--border);
    transition: background 0.25s ease;
}

.derakhti-table-row:hover {
    background: #F9FAFB;
}

.derakhti-table-row:last-child {
    border-bottom: none;
}

.derakhti-table-row td {
    padding: 12px 16px;
    color: var(--text-primary);
    font-size: 13px;
    vertical-align: middle;
}

/* تصویر استوری */
.derakhti-table-row td img {
    object-fit: cover;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    transition: transform 0.25s ease;
}

.derakhti-table-row td img:hover {
    transform: scale(1.04);
}

/* بج شناسه */
.derakhti-category-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
    background: var(--primary-soft);
    color: var(--primary);
    border: 1px solid #E0E7FF;
}

/* گروه دکمه‌ها */
.derakhti-action-group {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

/* دکمه‌های عملیات */
.derakhti-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 7px 12px;
    border-radius: var(--radius-sm);
    font-size: 12px;
    font-weight: 600;
    transition: all 0.25s ease;
    text-decoration: none;
    border: 1px solid transparent;
    cursor: pointer;
}

.derakhti-action-btn:hover {
    transform: translateY(-2px);
}

.derakhti-action-btn:active {
    transform: translateY(0) scale(0.97);
}

/* مشاهده */
.derakhti-action-btn.view {
    color: var(--text-primary);
    background: var(--bg-soft);
    border-color: var(--border);
}

.derakhti-action-btn.view:hover {
    background: var(--primary-soft);
    color: var(--primary);
    border-color: #C7D2FE;
}

/* ویرایش */
.derakhti-action-btn.edit {
    color: var(--primary);
    background: var(--primary-soft);
    border-color: #E0E7FF;
    box-shadow: none;
}

.derakhti-action-btn.edit:hover {
    background: var(--primary);
    color: var(--white);
    border-color: var(--primary);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.18);
}

/* حذف */
.derakhti-action-btn.delete {
    color: #DC2626;
    background: #FEF2F2;
    border-color: #FECACA;
}

.derakhti-action-btn.delete:hover {
    background: #DC2626;
    color: var(--white);
    border-color: #DC2626;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
}

/* شمارنده */
.derakhti-counter {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--primary-soft);
    color: var(--primary);
    font-size: 13px;
    font-weight: 700;
    padding: 6px 16px;
    border-radius: 50px;
    border: 1px solid #E0E7FF;
}

/* جستجو */
.derakhti-search {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 11px 16px 11px 44px;
    color: var(--text-primary);
    font-size: 14px;
    transition: all 0.25s ease;
    width: 100%;
    max-width: 300px;
    outline: none;
}

.derakhti-search::placeholder {
    color: var(--text-placeholder);
}

.derakhti-search:hover {
    border-color: #C7D2FE;
}

.derakhti-search:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.10);
}

.derakhti-search-wrap {
    position: relative;
}

.derakhti-search-wrap .search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
}

/* اسکرول جدول */
.derakhti-table-wrap {
    overflow-x: auto;
    scrollbar-width: thin;
    scrollbar-color: #A5B4FC transparent;
}

.derakhti-table-wrap::-webkit-scrollbar {
    height: 6px;
}

.derakhti-table-wrap::-webkit-scrollbar-track {
    background: transparent;
}

.derakhti-table-wrap::-webkit-scrollbar-thumb {
    background: #A5B4FC;
    border-radius: 10px;
}

.derakhti-table-wrap::-webkit-scrollbar-thumb:hover {
    background: var(--primary);
}

/* حالت خالی */
.derakhti-empty {
    padding: 60px 20px;
    text-align: center;
}

.derakhti-empty svg {
    width: 64px;
    height: 64px;
    fill: none;
    stroke: #A5B4FC;
    margin: 0 auto 16px;
}

.derakhti-empty h3 {
    color: var(--text-primary);
    font-size: 18px;
    font-weight: 700;
}

.derakhti-empty p {
    color: var(--text-muted);
    font-size: 14px;
    margin-top: 6px;
}

/* دکمه افزودن */
.derakhti-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 20px;
    background: var(--primary);
    color: var(--white);
    border-radius: var(--radius-md);
    font-weight: 700;
    font-size: 14px;
    transition: all 0.25s ease;
    text-decoration: none;
    border: none;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.18);
    position: relative;
    overflow: hidden;
}

.derakhti-add-btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(79, 70, 229, 0.24);
    color: var(--white);
}

.derakhti-add-btn:active {
    transform: translateY(0) scale(0.97);
}

/* تگ والد */
.derakhti-parent-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 600;
    background: var(--bg-soft);
    color: var(--text-muted);
    border: 1px solid var(--border);
}

/* فوتر جدول */
.derakhti-table-footer {
    background: var(--bg-soft);
    border-top: 1px solid var(--border);
    padding: 12px 16px;
}

/* ریسپانسیو */
@media (max-width: 768px) {
    .derakhti-table-row td {
        padding: 10px 12px;
        font-size: 12px;
    }

    .derakhti-table-header th {
        padding: 10px 12px;
        font-size: 10px;
    }

    .derakhti-action-btn {
        padding: 6px 9px;
        font-size: 11px;
    }

    .derakhti-action-btn span {
        display: none;
    }

    .derakhti-search {
        max-width: 100%;
        font-size: 13px;
    }

    .derakhti-counter {
        font-size: 12px;
        padding: 4px 12px;
    }

    .derakhti-add-btn {
        padding: 8px 14px;
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .derakhti-table-row td {
        padding: 8px;
        font-size: 11px;
    }

    .derakhti-table-header th {
        padding: 8px;
        font-size: 9px;
    }

    .derakhti-action-btn {
        padding: 5px 7px;
        font-size: 10px;
    }

    .derakhti-table-row td img {
        max-width: 75px;
        height: 45px;
    }
}

</style>

<div class="w-full">
    
    <!-- ===== هدر لیست ===== -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6 ">
        <div>
            <h2 class="text-xl font-bold" style="color: var(--metronic-dark);"> لیست استوری ها</h2>
            <p class="text-sm mt-1" style="color: var(--metronic-text-dark);">مدیریت استوری ها</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{route('story.create')}}" class="derakhti-add-btn">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                استوری جدید
            </a>
        </div>
    </div>

    <!-- ===== کارت جدول ===== -->
    <div class="derakhti-table-card">
        
        <!-- ===== نوار جستجو ===== -->
        <div class="p-4 border-b" style="border-color: var(--metronic-border);">
            <div class="derakhti-search-wrap">
                <svg class="search-icon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchCategory" placeholder="جستجوی استوری ها..." class="derakhti-search">
            </div>
        </div>

        <!-- ===== جدول ===== -->
        <div class="derakhti-table-wrap">
            <table class="w-full" id="categoryTable">
                <thead class="derakhti-table-header">
                    <tr>
                        <th style="width:50px;">#</th>
                        <!-- <th>تصویر</th> -->
                        <th>تصویر</th>
                        <th>عنوان</th>
                        <th class="hidden md:table-cell">خلاصه</th>
                        <th class="text-center" style="min-width:140px;">عملیات</th>
                    </tr>
                </thead>
                <tbody id="categoryTableBody">
                    @forelse($main_stories as $main_story)
                    <tr class="derakhti-table-row" data-id="{{$main_story->id}}" data-title="{{$main_story->title}}" data-slug="{{$main_story->slug}}">
                        <td>
                            <span class="derakhti-category-badge">#{{$main_story->id}}</span>
                        </td>
                       
                        <td>
                            <img class = "w-[100px] h-[50px] rounded-[15px]" src="{{asset('storage/story/' . $main_story->img)}}" alt="">
                        </td>
                        <td>
                            <div class="font-semibold" style="color: var(--metronic-dark);">{{$main_story->title}}</div>
                        </td>
                        <td class="hidden md:table-cell">
                            @if($main_story->summry)
                                <span class="text-sm" style="color: var(--metronic-dark);">{{ $main_story->summry}}</span>
                            @else
                                <span class="text-xs" style="color: var(--metronic-text-dark);">—</span>
                            @endif
                        </td>
                       
                      

                        <td>
                            <div class="derakhti-action-group">
                                <a href="{{route('main_story.edit',['main_story'=>$main_story->id])}}" class="derakhti-action-btn edit" title="ویرایش دسته‌بندی">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    <span class="hidden sm:inline">ویرایش</span>
                                </a>
                                <a href="{{route('main_story.store_content',['main_story'=>$main_story->id])}}" class="derakhti-action-btn edit" title="ویرایش دسته‌بندی">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    <span class="hidden sm:inline">محتواهای استوری</span>
                                </a>
                                <a href="{{route('main_story.delete',['main_story'=>$main_story->id])}}" class="derakhti-action-btn delete" title="حذف دسته‌بندی" onclick="return confirm('آیا از حذف دسته‌بندی «{{$main_story->title}}» مطمئن هستید؟')">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                    <span class="hidden sm:inline">حذف</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="derakhti-empty">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <path d="M4 7h16M4 12h16M4 17h10"/>
                                    <rect x="2" y="3" width="20" height="18" rx="2"/>
                                </svg>
                                <h3>هیچ دسته‌بندی‌ای یافت نشد</h3>
                                <p>برای شروع، روی دکمه «دسته‌بندی جدید» کلیک کنید</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ===== فوتر جدول ===== -->
        <div class="derakhti-table-header px-4 py-3 border-t" style="border-color: var(--metronic-border);">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs" style="color: var(--metronic-text-dark);">
                <span>آخرین بروزرسانی: <strong style="color: var(--metronic-dark);">{{ now()->format('Y/m/d H:i') }}</strong></span>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchCategory');
        const table = document.getElementById('categoryTable');
        const rows = table.querySelectorAll('tbody tr');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();

                rows.forEach(row => {
                    const title = row.getAttribute('data-title')?.toLowerCase() || '';
                    const slug = row.getAttribute('data-slug')?.toLowerCase() || '';
                    const id = row.getAttribute('data-id') || '';

                    const match = title.includes(query) || slug.includes(query) || id.includes(query);
                    row.style.display = match ? '' : 'none';
                });
            });
        }
    });
</script>

@endsection