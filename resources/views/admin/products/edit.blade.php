@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12 text-right" dir="rtl" x-data="productEditForm()">
    <div class="bg-white dark:bg-gray-900 rounded-[3rem] border border-gray-100 dark:border-gray-800 p-10 shadow-2xl">
        <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-8">تعديل المنتج<span class="text-indigo-600">.</span></h2>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">اسم المنتج</label>
                <input type="text" name="name" value="{{ $product->name }}" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-2xl p-4 text-gray-900 dark:text-white font-bold focus:ring-2 focus:ring-indigo-500 transition">
            </div>

            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">السعر ($)</label>
                <input type="number" name="price" value="{{ $product->price }}" step="0.01" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-2xl p-4 text-gray-900 dark:text-white font-bold focus:ring-2 focus:ring-indigo-500 transition">
            </div>

            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">الوصف</label>
                <textarea name="description" rows="4" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-2xl p-4 text-gray-900 dark:text-white font-bold focus:ring-2 focus:ring-indigo-500 transition">{{ $product->description }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">الألوان المتاحة</label>
                <div class="space-y-4">
                    <!-- Color Presets -->
                    <div class="flex flex-wrap gap-2">
                        <template x-for="color in presetColors" :key="color">
                            <button type="button" 
                                    @click="toggleColor(color)"
                                    :class="colors.includes(color) ? 'ring-2 ring-indigo-500 scale-110' : 'opacity-60 hover:opacity-100'"
                                    class="w-10 h-10 rounded-xl border-2 border-gray-200 dark:border-gray-700 transition-all duration-200"
                                    :style="`background-color: ${color}`"
                                    :title="color">
                            </button>
                        </template>
                    </div>
                    
                    <!-- Custom Color Input -->
                    <div class="flex gap-2">
                        <input type="color" 
                               @change="addCustomColor($event.target.value)"
                               class="w-12 h-12 rounded-xl border-2 border-gray-200 dark:border-gray-700 cursor-pointer">
                        <input type="text" 
                               x-model="customColor"
                               @keyup.enter="addCustomColor(customColor)"
                               placeholder="أدخل لون (مثال: #FF5733)"
                               class="flex-1 bg-gray-50 dark:bg-gray-800 border-none rounded-xl p-3 text-gray-900 dark:text-white font-bold text-sm focus:ring-2 focus:ring-indigo-500 transition">
                    </div>
                    
                    <!-- Selected Colors Display -->
                    <div x-show="colors.length > 0" class="flex flex-wrap gap-2">
                        <template x-for="(color, index) in colors" :key="index">
                            <div class="flex items-center gap-2 bg-gray-50 dark:bg-gray-800 rounded-xl px-3 py-2">
                                <div class="w-6 h-6 rounded-lg border border-gray-300 dark:border-gray-600" 
                                     :style="`background-color: ${color}`"></div>
                                <span class="text-xs font-bold text-gray-700 dark:text-gray-300" x-text="color"></span>
                                <button type="button" 
                                        @click="removeColor(index)"
                                        class="text-red-500 hover:text-red-700 text-xs font-black">×</button>
                            </div>
                        </template>
                    </div>
                    
                    <!-- Hidden Input for Form Submission -->
                    <input type="hidden" name="colors" :value="JSON.stringify(colors)">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">المقاسات المتاحة</label>
                <div class="space-y-4">
                    <!-- Size Presets -->
                    <div class="flex flex-wrap gap-2">
                        <template x-for="size in presetSizes" :key="size">
                            <button type="button" 
                                    @click="toggleSize(size)"
                                    :class="sizes.includes(size) ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300'"
                                    class="px-4 py-2 rounded-xl font-black text-sm transition-all duration-200 hover:scale-105">
                                <span x-text="size"></span>
                            </button>
                        </template>
                    </div>
                    
                    <!-- Custom Size Input -->
                    <div class="flex gap-2">
                        <input type="text" 
                               x-model="newSize"
                               @keyup.enter="addCustomSize()"
                               placeholder="مقاس مخصص (مثال: 43)"
                               class="flex-1 bg-gray-50 dark:bg-gray-800 border-none rounded-xl p-3 text-gray-900 dark:text-white font-bold text-sm focus:ring-2 focus:ring-indigo-500 transition">
                        <button type="button" 
                                @click="addCustomSize()"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-black text-sm hover:bg-indigo-700 transition">
                            إضافة
                        </button>
                    </div>
                    
                    <!-- Selected Sizes Display -->
                    <div x-show="sizes.length > 0" class="flex flex-wrap gap-2">
                        <template x-for="(size, index) in sizes" :key="index">
                            <div class="flex items-center gap-2 bg-gray-50 dark:bg-gray-800 rounded-xl px-3 py-2">
                                <span class="text-xs font-bold text-gray-700 dark:text-gray-300" x-text="size"></span>
                                <button type="button" 
                                        @click="removeSize(index)"
                                        class="text-red-500 hover:text-red-700 text-xs font-black">×</button>
                            </div>
                        </template>
                    </div>
                    
                    <!-- Hidden Input for Form Submission -->
                    <input type="hidden" name="sizes" :value="JSON.stringify(sizes)">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">صورة المنتج</label>
                <div class="flex items-center gap-4 mb-4">
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-20 h-20 rounded-2xl object-cover border-2 border-indigo-500">
                    <span class="text-gray-400 text-xs font-bold italic">الصورة الحالية</span>
                </div>
                <input type="file" name="image" accept="image/*" class="w-full text-gray-400 font-bold text-sm">
            </div>

            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_ai_enabled" {{ $product->is_ai_enabled ? 'checked' : '' }} 
                           class="w-5 h-5 text-indigo-600 bg-gray-50 dark:bg-gray-800 border-gray-300 dark:border-gray-700 rounded-xl focus:ring-2 focus:ring-indigo-500">
                    <span class="text-sm font-bold text-gray-700 dark:text-gray-300">تفعيل خاصية التجربة الافتراضية بالذكاء الاصطناعي</span>
                </label>
            </div>

            <div class="flex gap-4 pt-6">
                <button type="submit" class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl font-black hover:bg-indigo-700 transition shadow-lg shadow-indigo-200 dark:shadow-none">
                    حفظ التعديلات ✅
                </button>
                <a href="{{ route('admin.dashboard') }}" class="px-8 py-4 bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 rounded-2xl font-black hover:bg-gray-200 transition">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function productEditForm() {
    return {
        colors: @json($product->colors ?? []),
        sizes: @json($product->sizes ?? []),
        customColor: '',
        newSize: '',
        presetColors: [
            '#000000', '#FFFFFF', '#FF0000', '#00FF00', '#0000FF',
            '#FFFF00', '#FF00FF', '#00FFFF', '#FFA500', '#800080',
            '#FFC0CB', '#A52A2A', '#808080', '#FFD700', '#4B0082',
            '#00CED1', '#FF1493', '#32CD32', '#FF6347', '#4169E1'
        ],
        presetSizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL', '36', '37', '38', '39', '40', '41', '42', '43', '44', '45'],
        
        toggleColor(color) {
            const index = this.colors.indexOf(color);
            if (index > -1) {
                this.colors.splice(index, 1);
            } else {
                this.colors.push(color);
            }
        },
        
        addCustomColor(color) {
            color = color || this.customColor;
            if (color && !this.colors.includes(color)) {
                this.colors.push(color);
                this.customColor = '';
            }
        },
        
        removeColor(index) {
            this.colors.splice(index, 1);
        },
        
        toggleSize(size) {
            const index = this.sizes.indexOf(size);
            if (index > -1) {
                this.sizes.splice(index, 1);
            } else {
                this.sizes.push(size);
            }
        },
        
        addCustomSize() {
            if (this.newSize && !this.sizes.includes(this.newSize)) {
                this.sizes.push(this.newSize);
                this.newSize = '';
            }
        },
        
        removeSize(index) {
            this.sizes.splice(index, 1);
        }
    }
}
</script>
@endsection