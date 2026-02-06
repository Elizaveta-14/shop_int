<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Ваша корзина — SHOP_INT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6 md:p-12">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-3xl shadow-lg border border-gray-100">
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <h1 class="text-3xl font-black text-gray-800">Корзина</h1>
            <a href="/" class="text-indigo-600 hover:text-indigo-800 transition">← Назад к покупкам</a>
        </div>

        @if(session('cart') && count(session('cart')) > 0)
            <div class="space-y-4">
                @php $total = 0; @endphp
                @foreach(session('cart') as $id => $details)
                    @php $total += $details['price'] * $details['quantity']; @endphp
                    <div class="flex justify-between items-center bg-gray-50 p-4 rounded-2xl">
                        <div>
                            <p class="font-bold text-lg text-gray-800">{{$details['name']}}</p>
                            <p class="text-sm text-gray-600">{{$details['quantity']}} шт. × {{number_format($details['price'], 0, ',', ' ')}} ₽</p>
                        </div>
                        <p class="font-black text-indigo-600 text-xl">{{number_format($details['price'] * $details['quantity'], 0, ',', ' ')}} ₽</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 border-t pt-6 flex justify-between items-center">
                <div>
                    <p class="text-gray-500">Итого к оплате:</p>
                    <p class="text-4xl font-black text-gray-900">{{number_format($total, 0, ',', ' ')}} ₽</p>
                </div>
                <a href="{{ route('checkout.show') }}" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-bold text-lg hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                    Оформить заказ
                </a>
            </div>
        @else
            <div class="text-center py-20">
                <p class="text-gray-400 text-xl mb-6">Ваша корзина пуста :(</p>
                <a href="/" class="bg-gray-900 text-white px-8 py-3 rounded-xl font-bold">За покупками!</a>
            </div>
        @endif
    </div>
</body>
</html>
