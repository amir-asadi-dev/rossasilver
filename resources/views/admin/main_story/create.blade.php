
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
}

/* کارت اصلی */
.vafadar-user-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 0;
    box-shadow: var(--shadow-sm);
    transition: box-shadow 0.3s ease;
    max-width: 100%;
    margin: 0 auto;
    overflow: hidden;
    position: relative;
}

.vafadar-user-card:hover {
    box-shadow: var(--shadow-md);
}

/* هدر فرم */
.vafadar-form-header {
    background: var(--white);
    padding: 24px 32px;
    position: relative;
    overflow: hidden;
    border-bottom: 1px solid var(--border);
}

.vafadar-form-header::after {
    content: '';
    position: absolute;
    top: -40px;
    left: -40px;
    width: 160px;
    height: 160px;
    background: radial-gradient(
        circle,
        rgba(79, 70, 229, 0.08) 0%,
        transparent 70%
    );
    pointer-events: none;
}

.vafadar-form-header h2 {
    color: var(--text-primary);
    font-size: 20px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 14px;
    position: relative;
    z-index: 1;
    margin: 0;
}

.vafadar-form-header .header-icon {
    width: 46px;
    height: 46px;
    background: var(--primary-soft);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
    flex-shrink: 0;
}

.vafadar-form-header .header-icon svg {
    stroke: var(--primary);
}

.vafadar-form-header p {
    color: var(--text-muted) !important;
    font-size: 14px;
    margin-top: 4px;
    margin-right: 60px;
}

/* بدنه فرم */
.vafadar-user-card > form {
    padding: 28px 32px 0;
}

/* برچسب فیلدها */
.vafadar-label {
    color: var(--text-primary);
    font-size: 13px;
    font-weight: 600;
    display: block;
    margin-bottom: 8px;
    padding-right: 4px;
}

.vafadar-label::after {
    content: '';
    display: inline-block;
    width: 5px;
    height: 5px;
    background: var(--primary);
    border-radius: 50%;
    margin-right: 6px;
    vertical-align: middle;
    opacity: 0.8;
}

/* ورودی‌ها */
.vafadar-input {
    width: 100%;
    padding: 12px 16px;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    color: var(--text-primary);
    font-size: 14px;
    transition: all 0.25s ease;
    outline: none;
}

.vafadar-input::placeholder {
    color: var(--text-placeholder);
    font-size: 13px;
}

.vafadar-input:hover {
    border-color: #C7D2FE;
}

.vafadar-input:focus {
    background: var(--white);
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.10);
}

/* ورودی فایل */
input[type="file"].vafadar-input {
    background: var(--bg-soft);
    cursor: pointer;
}

input[type="file"].vafadar-input::file-selector-button {
    background: var(--primary-soft);
    color: var(--primary);
    border: none;
    border-radius: 6px;
    padding: 7px 12px;
    margin-left: 10px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s ease;
}

input[type="file"].vafadar-input::file-selector-button:hover {
    background: #E0E7FF;
}

/* دکمه ثبت */
.vafadar-submit-btn {
    width: 100%;
    padding: 14px;
    background: var(--primary);
    border: none;
    border-radius: var(--radius-md);
    color: var(--white);
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.25s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.18);
    position: relative;
    overflow: hidden;
}

.vafadar-submit-btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(79, 70, 229, 0.25);
}

.vafadar-submit-btn:active {
    transform: translateY(0) scale(0.99);
}

.vafadar-submit-btn svg {
    fill: var(--white) !important;
}

/* پیام‌ها */
#messagee {
    background: var(--white);
    border: 1px solid var(--border);
    color: var(--text-primary);
    box-shadow: var(--shadow-md);
}

/* فوتر */
.vafadar-footer {
    text-align: center;
    padding: 20px 32px 24px;
    color: var(--text-muted);
    font-size: 12px;
    border-top: 1px solid var(--border);
    margin-top: 24px;
    background: var(--white);
}

/* ریسپانسیو */
@media (max-width: 640px) {
    .vafadar-form-header {
        padding: 20px;
    }

    .vafadar-form-header h2 {
        font-size: 18px;
    }

    .vafadar-form-header p {
        margin-right: 0;
    }

    .vafadar-user-card > form {
        padding: 22px 20px 0;
    }

    .vafadar-footer {
        padding: 16px 20px 20px;
    }

    .vafadar-input {
        padding: 10px 14px;
        font-size: 13px;
    }

    .vafadar-submit-btn {
        padding: 13px;
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .vafadar-form-header {
        padding: 16px;
    }

    .vafadar-form-header h2 {
        font-size: 16px;
    }

    .vafadar-form-header .header-icon {
        width: 38px;
        height: 38px;
    }

    .vafadar-user-card > form {
        padding: 16px 14px 0;
    }

    .vafadar-footer {
        padding: 14px 14px 16px;
    }

    .vafadar-input {
        padding: 9px 12px;
        font-size: 12px;
    }

    .vafadar-submit-btn {
        padding: 12px;
        font-size: 14px;
    }
}

</style>

<div class="w-full flex justify-center py-6 px-4">
    <div class="vafadar-user-card w-full">

        @if(session('message'))
            <div id="messagee" class="py-5 mx-8 rounded-lg shadow-lg bg-gray-300 fixed top-5 left-10 z-40 flex justify-center items-center transition-all duration-300">
                <span class="font-bold text-sm text-slate-500">
                    {{ session('message') }}
                </span>
            </div>
        @endif

        <!-- ===== هدر ===== -->
        <div class="vafadar-form-header">
            <h2>
                <span class="header-icon">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M20 7h-4.5L15 4h-6L8.5 7H4v11h16V7z"/>
                        <circle cx="9" cy="13" r="2"/>
                        <circle cx="15" cy="13" r="2"/>
                        <path d="M9 13h6"/>
                    </svg>
                </span>
                ایجاد استوری جدید
            </h2>

            <p class="text-sm text-[#9A9CAE] mt-1 mr-12">
                اطلاعات استوری را وارد کنید
            </p>
        </div>

        <!-- ===== فرم ===== -->
        <form action="{{ route('main_story.store') }}"
              method="post"
              class="grid grid-cols-1 sm:grid-cols-2 gap-2"
              enctype="multipart/form-data">

            @csrf

            {{-- نمایش خطاهای ولیدیشن --}}
            @if ($errors->any())
                <div class="sm:col-span-2 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                    <ul class="list-disc pr-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- عنوان -->
            <div class="mb-4">
                <label class="vafadar-label">عنوان</label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="عنوان خود را وارد کنید"
                    class="vafadar-input"
                    maxlength="255"
                    
                >

                @error('title')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- کپشن -->
            <div class="mb-4">
                <label class="vafadar-label">کپشن</label>

                <input
                    type="text"
                    name="summry"
                    value="{{ old('summry') }}"
                    placeholder="کپشن خود را وارد کنید"
                    class="vafadar-input"
                >

                @error('summry')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- تصویر -->
            <div class="mb-4">
                <label class="vafadar-label">عکس</label>

                <input
                    type="file"
                    name="img"
                    class="vafadar-input"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    
                >

                <p class="text-xs text-gray-500 mt-2">
                    فرمت‌های مجاز: JPG، JPEG، PNG و WEBP
                    <br>
                    حداکثر حجم تصویر: ۳۰ مگابایت
                </p>

                @error('img')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- دکمه ثبت -->
            <button type="submit" class="vafadar-submit-btn sm:col-span-2">
                <span>ثبت استوری</span>
            </button>

        </form>

        <!-- ===== فوتر ===== -->
        <div class="vafadar-footer">
            <span>© ۱۴۰۳ · تمام حقوق محفوظ است</span>
        </div>

    </div>
</div>

<script>
    const messageElement = document.getElementById('messagee');

    if (messageElement) {
        setTimeout(function () {
            messageElement.classList.add('opacity-0');
        }, 4000);
    }
</script>

@endsection
