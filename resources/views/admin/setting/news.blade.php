@extends('admin.app.dashboard')
@section('title', 'روساسیلور | تنظیمات دسته بندی')
@section('content')
<form action="{{route('setting.news_store')}}"class = "mx-auto w-8/12 flex flex-col gap-5 border-1 border-gray-300 p-5 rounded-[20px]" method = "post">
      @csrf
      <span>تنظیمات  اخبار</span>
      <div class="w-full flex items-center justify-between">
          <label for="">عنوان</label>
          <input type="text" id="titlenews" name="setting[titlenews]"
          value="{{ $setting['titlenews'] ?? '' }}"
          placeholder="مثلا اخبار و داستان"
          class="w-5/10 px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
        </div>
      <div class="w-full flex items-center justify-between">
          <label for="">متن دکمه</label>
          <input type="text" id="newsbutton" name="setting[newsbutton]"
          value="{{ $setting['newsbutton'] ?? '' }}"
          placeholder="مثلا اخبار ها"
          class="w-5/10 px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
        </div>
      <div class="w-full flex items-center justify-between">
          <label for="">لینک دکمه</label>
          <input type="text" id="newsbuttonlink" name="setting[newsbuttonlink]"
          value="{{ $setting['newsbuttonlink'] ?? '' }}"
          placeholder="https://"
          class="w-5/10 px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
        </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-4 sticky bottom-4">
            <button type="submit"
                class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 shadow-sm hover:shadow transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                ذخیره تغییرات
            </button>
</form>
@endsection