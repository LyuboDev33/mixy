
<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">

    <title>Потвърждение на поръчка | Микс Шоп</title>
</head>

<body style="margin:0;padding:0;background:#f8f9ff;font-family:Arial,Helvetica,sans-serif;color:#12162f;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
        style="background:#f8f9ff;">

        <tr>
            <td align="center" style="padding:32px 12px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:640px;background:#ffffff;border:1px solid #e8eaf6;border-radius:18px;">

                    <!-- Header -->
                    <tr>
                        <td align="center"
                            style="padding:26px;background:#12162f;border-radius:18px 18px 0 0;">

                            <div style="font-size:26px;font-weight:800;color:#ffffff;">
                                МИКС<span style="color:#a99dff;"> ШОП</span>
                            </div>

                            <div style="margin-top:8px;font-size:11px;letter-spacing:2px;color:#b8bcd2;">
                                ОНЛАЙН МАГАЗИН
                            </div>

                        </td>
                    </tr>

                    <!-- Confirmation -->
                    <tr>
                        <td align="center" style="padding:36px 24px 28px;">

                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center" width="64" height="64"
                                        style="background:#f0eeff;color:#5b4cf0;border-radius:50%;font-size:30px;font-weight:bold;">
                                        &#10003;
                                    </td>
                                </tr>
                            </table>

                            <h1 style="margin:22px 0 12px;font-size:26px;line-height:1.3;color:#12162f;">
                                Благодарим Ви за поръчката!
                            </h1>

                            <p style="margin:0;font-size:14px;line-height:1.8;color:#6c7190;">
                                Здравейте, {{ $order->first_name }}!
                                Вашата поръчка беше успешно получена
                                и предстои да бъде обработена от нашия екип.
                            </p>

                        </td>
                    </tr>

                    <!-- Order Number -->
                    <tr>
                        <td style="padding:0 24px 30px;">

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#f0eeff;border-radius:12px;">

                                <tr>
                                    <td align="center" style="padding:22px 16px;">

                                        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;color:#6c7190;">
                                            НОМЕР НА ПОРЪЧКАТА
                                        </div>

                                        <div style="margin-top:8px;font-size:23px;font-weight:800;color:#5b4cf0;">
                                            {{ $order->order_number }}
                                        </div>

                                        <div style="margin-top:10px;font-size:12px;color:#6c7190;">
                                            Статус: Получена
                                        </div>

                                    </td>
                                </tr>

                            </table>

                        </td>
                    </tr>

                    <!-- Products -->
                    <tr>
                        <td style="padding:0 24px 28px;">

                            <h2 style="margin:0 0 16px;font-size:19px;color:#12162f;">
                                Продукти в поръчката
                            </h2>

                            @foreach ($orderProducts as $product)

                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                    style="border:1px solid #e8eaf6;border-radius:12px;margin-bottom:12px;">

                                    <tr>

                                        @if ($product->product_image)

                                            <td width="85" valign="middle"
                                                style="padding:14px 0 14px 14px;">

                                                <img
                                                    src="{{ asset('assets/images/products/' . $product->product_image) }}"
                                                    alt="{{ $product->product_name }}"
                                                    width="70"
                                                    style="display:block;width:70px;height:auto;border:0;border-radius:8px;">

                                            </td>

                                        @endif

                                        <td valign="middle" style="padding:16px;">

                                            <div style="font-size:14px;font-weight:700;line-height:1.5;color:#12162f;">
                                                {{ $product->product_name }}
                                            </div>

                                            <div style="margin-top:7px;font-size:12px;line-height:1.7;color:#6c7190;">
                                                Количество: {{ $product->quantity }} бр.
                                            </div>

                                            <div style="margin-top:3px;font-size:12px;color:#6c7190;">
                                                Единична цена
                                            </div>

                                        </td>

                                        <td align="right" valign="middle"
                                            style="padding:16px 14px 16px 0;white-space:nowrap;">

                                            <strong style="font-size:16px;color:#5b4cf0;">
                                                {{ number_format($product->final_price, 2, '.', '') }} €
                                            </strong>

                                        </td>

                                    </tr>

                                </table>

                            @endforeach

                        </td>
                    </tr>

                    <!-- Order Summary -->
                    <tr>
                        <td style="padding:0 24px 28px;">

                            <h2 style="margin:0 0 14px;font-size:19px;color:#12162f;">
                                Обобщение на поръчката
                            </h2>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#f8f9ff;border:1px solid #e8eaf6;border-radius:12px;">

                                <tr>
                                    <td style="padding:20px 18px 10px;font-size:14px;color:#6c7190;">
                                        Междинна сума
                                    </td>

                                    <td align="right"
                                        style="padding:20px 18px 10px;font-size:14px;color:#12162f;">
                                        {{ number_format($order->subtotal, 2, '.', '') }} €
                                    </td>
                                </tr>

                                @if ($promoCode)

                                    <tr>
                                        <td style="padding:10px 18px;font-size:14px;color:#6c7190;">
                                            Промокод

                                            <div style="margin-top:4px;font-size:12px;color:#5b4cf0;">
                                                {{ $promoCode->promo_code_name }}
                                            </div>
                                        </td>

                                        <td align="right"
                                            style="padding:10px 18px;font-size:14px;font-weight:700;color:#22b8a3;">
                                            -{{ $promoCode->percentage_promo_code }}%
                                        </td>
                                    </tr>

                                @endif

                                <tr>
                                    <td style="padding:10px 18px 20px;font-size:14px;color:#6c7190;">
                                        Доставка
                                    </td>

                                    <td align="right"
                                        style="padding:10px 18px 20px;font-size:12px;color:#6c7190;">

                                        @if ($order->delivery_price > 0)
                                            {{ number_format($order->delivery_price, 2, '.', '') }} €
                                        @else
                                            Уточнява се допълнително
                                        @endif

                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:20px 18px;border-top:1px solid #e8eaf6;font-size:16px;font-weight:700;color:#12162f;">
                                        Обща сума
                                    </td>

                                    <td align="right"
                                        style="padding:20px 18px;border-top:1px solid #e8eaf6;font-size:25px;font-weight:800;color:#5b4cf0;white-space:nowrap;">
                                        {{ number_format($order->total, 2, '.', '') }} €
                                    </td>
                                </tr>

                            </table>

                            @if ($order->delivery_price == 0)

                                <p style="margin:10px 0 0;font-size:12px;line-height:1.7;color:#6c7190;">
                                    Цената на доставката не е включена в общата сума
                                    и ще бъде уточнена допълнително.
                                </p>

                            @endif

                        </td>
                    </tr>

                    <!-- Customer Information -->
                    <tr>
                        <td style="padding:0 24px 28px;">

                            <h2 style="margin:0 0 14px;font-size:19px;color:#12162f;">
                                Данни за получателя
                            </h2>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="border:1px solid #e8eaf6;border-radius:12px;">

                                <tr>
                                    <td style="padding:18px;font-size:14px;line-height:2;color:#6c7190;">

                                        <strong style="color:#12162f;">Име:</strong>
                                        {{ $order->first_name }} {{ $order->last_name }}
                                        <br>

                                        <strong style="color:#12162f;">Телефон:</strong>
                                        {{ $order->phone }}
                                        <br>

                                        <strong style="color:#12162f;">Имейл:</strong>
                                        {{ $order->email }}
                                        <br>

                                        @if ($order->delivery_method === 'personal')

                                            <strong style="color:#12162f;">Град:</strong>
                                            {{ $order->city }}
                                            <br>

                                            <strong style="color:#12162f;">Адрес:</strong>
                                            {{ $order->personal_address }}

                                        @else

                                            <strong style="color:#12162f;">Доставка:</strong>
                                            До офис на куриер

                                        @endif

                                    </td>
                                </tr>

                            </table>

                        </td>
                    </tr>

                    <!-- Invoice Information -->
                    @if ($order->request_invoice)

                        <tr>
                            <td style="padding:0 24px 28px;">

                                <h2 style="margin:0 0 14px;font-size:19px;color:#12162f;">
                                    Данни за фактура
                                </h2>

                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                    style="border:1px solid #e8eaf6;border-radius:12px;">

                                    <tr>
                                        <td style="padding:18px;font-size:14px;line-height:2;color:#6c7190;">

                                            <strong style="color:#12162f;">Фирма:</strong>
                                            {{ $order->company_name }}
                                            <br>

                                            <strong style="color:#12162f;">МОЛ:</strong>
                                            {{ $order->company_mol }}
                                            <br>

                                            <strong style="color:#12162f;">ЕИК / Булстат:</strong>
                                            {{ $order->company_bulstat }}
                                            <br>

                                            <strong style="color:#12162f;">Адрес:</strong>
                                            {{ $order->company_address }}

                                        </td>
                                    </tr>

                                </table>

                            </td>
                        </tr>

                    @endif

                    <!-- Contact -->
                    <tr>
                        <td align="center" style="padding:0 24px 30px;">

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#f0eeff;border-radius:12px;">

                                <tr>
                                    <td align="center" style="padding:24px 18px;">

                                        <h3 style="margin:0 0 10px;font-size:16px;color:#12162f;">
                                            Имате въпроси?
                                        </h3>

                                        <p style="margin:0;font-size:13px;line-height:1.8;color:#6c7190;">
                                            При въпроси относно Вашата поръчка,
                                            можете да се свържете с нас на:
                                        </p>

                                        <a href="mailto:mixsi26eood@gmail.com"
                                            style="display:inline-block;margin-top:10px;font-size:14px;font-weight:700;color:#5b4cf0;text-decoration:none;">
                                            mixsi26eood@gmail.com
                                        </a>

                                    </td>
                                </tr>

                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center"
                            style="padding:28px 24px;background:#12162f;border-radius:0 0 18px 18px;">

                            <div style="font-size:20px;font-weight:800;color:#ffffff;">
                                МИКС<span style="color:#a99dff;"> ШОП</span>
                            </div>

                            <p style="margin:14px 0 0;font-size:13px;line-height:1.7;color:#d0d2e2;">
                                Благодарим Ви, че избрахте нас!
                            </p>

                            <p style="margin:12px 0 0;font-size:11px;line-height:1.7;color:#9a9fb8;">
                                Това е автоматично генериран имейл,
                                изпратен във връзка с Вашата поръчка.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>

    </table>

</body>

</html>
