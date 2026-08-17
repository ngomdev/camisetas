<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333333;
            font-size: 13px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
        }
        table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-collapse: collapse;
        }
        table td {
            padding: 8px;
            vertical-align: top;
        }
        .header-table td {
            padding-bottom: 40px;
        }
        .title {
            font-size: 28px;
            line-height: 28px;
            font-weight: bold;
            color: #0F0F10;
        }
        .gold-bar {
            height: 3px;
            background-color: #D4AF37;
            margin-bottom: 20px;
        }
        .info-table {
            margin-bottom: 30px;
        }
        .info-header {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            color: #888888;
            border-bottom: 1px solid #eeeeee;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }
        .items-table {
            margin-top: 20px;
        }
        .items-table th {
            background-color: #0F0F10;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            padding: 10px;
            text-align: left;
        }
        .items-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #eeeeee;
        }
        .totals-table {
            width: 40%;
            margin-left: 60%;
            margin-top: 30px;
        }
        .totals-table td {
            padding: 6px 10px;
            font-size: 12px;
        }
        .total-row {
            font-weight: bold;
            font-size: 15px;
            border-top: 2px solid #D4AF37;
            color: #0F0F10;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 60px;
            text-align: center;
            font-size: 10px;
            color: #999999;
            border-top: 1px solid #eeeeee;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td>
                    <span class="title">CAMISETAS DE FÚTBOL</span><br>
                    <span style="font-size: 10px; tracking-widest: 2px; color: #D4AF37;">BOUTIQUE PREMIUM</span>
                </td>
                <td class="text-right">
                    <strong>Factura Nº:</strong> FAC-{{ $order->order_number }}<br>
                    <strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y') }}<br>
                    <strong>Estado:</strong> PAGADO
                </td>
            </tr>
        </table>

        <div class="gold-bar"></div>

        <!-- Addresses Information -->
        <table class="info-table">
            <tr>
                <td style="width: 50%;">
                    <div class="info-header">Emisor</div>
                    <strong>Camisetas de Fútbol S.L.</strong><br>
                    CIF: B-00000000<br>
                    Paseo de la Castellana 250<br>
                    28046 Madrid, España<br>
                    soporte@camisetasdefutbol.es
                </td>
                <td style="width: 50%;">
                    <div class="info-header">Facturado a</div>
                    <strong>{{ $order->shipping_name }}</strong><br>
                    {{ $order->shipping_address }}<br>
                    {{ $order->shipping_postal_code }} - {{ $order->shipping_city }}<br>
                    España<br>
                    @if($order->shipping_phone) Tel: {{ $order->shipping_phone }} @endif
                </td>
            </tr>
        </table>

        <!-- Items Purchased -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th style="width: 15%;" class="text-right">Precio Unit.</th>
                    <th style="width: 12%;" class="text-right">Cant.</th>
                    <th style="width: 15%;" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->product->name }}</strong><br>
                            <span style="font-size: 10px; color: #666666;">Talla: {{ $item->size }}</span>
                            @if($item->custom_name || $item->custom_number)
                                <br><span style="font-size: 9px; color: #D4AF37;">Flocado Oficial: {{ $item->custom_name ?? '-' }} ({{ $item->custom_number ?? '-' }}) (+15,00 €)</span>
                            @endif
                        </td>
                        <td class="text-right">€{{ number_format($item->price, 2, ',', '.') }}</td>
                        <td class="text-right">{{ $item->quantity }}</td>
                        <td class="text-right">€{{ number_format($item->price * $item->quantity, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals breakdown -->
        <table class="totals-table">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">€{{ number_format($order->items->sum(fn($i) => $i->price * $i->quantity), 2, ',', '.') }}</td>
            </tr>
            @if($order->coupon_code)
                <tr>
                    <td style="color: #D4AF37;">Descuento (Cupón):</td>
                    <td class="text-right" style="color: #D4AF37;">
                        @php
                            $sub = $order->items->sum(fn($i) => $i->price * $i->quantity);
                            $discount = max(0, $sub + $order->shipping_cost - $order->total_amount);
                        @endphp
                        -€{{ number_format($discount, 2, ',', '.') }}
                    </td>
                </tr>
            @endif
            <tr>
                <td>Envío:</td>
                <td class="text-right">
                    @if($order->shipping_cost <= 0)
                        Gratis
                    @else
                        €{{ number_format($order->shipping_cost, 2, ',', '.') }}
                    @endif
                </td>
            </tr>
            <tr class="total-row">
                <td>Total Pagado:</td>
                <td class="text-right">€{{ number_format($order->total_amount, 2, ',', '.') }}</td>
            </tr>
        </table>

        <!-- Invoice footer message -->
        <div class="footer">
            <p>Gracias por tu compra en Camisetas de Fútbol Boutique. Este documento sirve como justificante oficial de pago.</p>
            <p>Para cualquier asistencia adicional sobre tu pedido o devoluciones, por favor contacta con soporte@camisetasdefutbol.es.</p>
        </div>

    </div>
</body>
</html>
