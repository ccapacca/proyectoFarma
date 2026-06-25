<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta {{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 13px; color: #111; background: #fff; max-width: 360px; margin: 0 auto; padding: 24px 16px; }

        .header { text-align: center; border-bottom: 2px dashed #ccc; padding-bottom: 14px; margin-bottom: 14px; }
        .header h1 { font-size: 20px; font-weight: 900; letter-spacing: -0.5px; }
        .header p { font-size: 11px; color: #555; margin-top: 2px; }

        .doc-type { text-align: center; margin: 10px 0; }
        .doc-type .badge { display: inline-block; background: #111; color: #fff; font-weight: 900; font-size: 15px; padding: 5px 22px; border-radius: 6px; letter-spacing: 1px; }
        .doc-number { text-align: center; font-size: 12px; color: #555; margin-top: 4px; }

        .section { margin: 14px 0; }
        .section-title { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #888; border-bottom: 1px solid #eee; padding-bottom: 4px; margin-bottom: 8px; }

        .row { display: flex; justify-content: space-between; margin-bottom: 3px; font-size: 12px; }
        .row .label { color: #555; }
        .row .value { font-weight: 600; text-align: right; }

        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        thead tr { border-bottom: 1px solid #ddd; }
        th { font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #888; padding: 4px 2px; text-align: left; font-weight: 700; }
        th:last-child, td:last-child { text-align: right; }
        td { padding: 6px 2px; font-size: 12px; border-bottom: 1px dashed #eee; vertical-align: top; }
        td .qty { color: #888; font-size: 11px; }

        .totals { border-top: 2px dashed #ccc; margin-top: 12px; padding-top: 12px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 4px; font-size: 12px; }
        .total-row.main { font-size: 16px; font-weight: 900; margin-top: 6px; padding-top: 6px; border-top: 1px solid #111; }

        .status-badge { text-align: center; margin: 14px 0; }
        .status-badge span { display: inline-block; padding: 5px 18px; border-radius: 99px; font-size: 12px; font-weight: 700; }
        .status-pagado { background: #dcfce7; color: #166534; }
        .status-pendiente { background: #fef9c3; color: #854d0e; }

        .footer { text-align: center; margin-top: 20px; border-top: 2px dashed #ccc; padding-top: 14px; font-size: 10px; color: #888; line-height: 1.7; }

        .print-btn { display: block; text-align: center; margin: 20px 0 0; }
        .print-btn button { background: #111; color: #fff; border: none; padding: 10px 32px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; }
        @media print {
            .print-btn { display: none; }
            body { max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>FARMACIA UNIVERSAL</h1>
    <p>Lima, Perú · RUC: 20123456789</p>
    <p>Av. Principal 123, Lima · Tel: (01) 234-5678</p>
</div>

<div class="doc-type">
    <div class="badge">BOLETA DE VENTA</div>
    <div class="doc-number">N° {{ $order->order_number }}</div>
</div>

<div class="section">
    <div class="section-title">Datos del cliente</div>
    <div class="row"><span class="label">Cliente</span><span class="value">{{ $order->user->name }}</span></div>
    <div class="row"><span class="label">Email</span><span class="value" style="font-size:11px">{{ $order->user->email }}</span></div>
    <div class="row"><span class="label">Fecha emisión</span><span class="value">{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span class="label">Método de pago</span><span class="value">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span></div>
</div>

<div class="section">
    <div class="section-title">Detalle de productos</div>
    <table>
        <thead>
            <tr>
                <th style="width:50%">Producto</th>
                <th style="text-align:center">Cant.</th>
                <th>P.Unit</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td style="text-align:center">{{ $item->quantity }}</td>
                <td style="text-align:right">S/ {{ number_format($item->price_at_time, 2) }}</td>
                <td>S/ {{ number_format($item->line_total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="totals">
    <div class="total-row">
        <span>Subtotal (sin IGV)</span>
        <span>S/ {{ number_format($order->subtotal, 2) }}</span>
    </div>
    <div class="total-row">
        <span>IGV (18%)</span>
        <span>S/ {{ number_format($order->igv_amount, 2) }}</span>
    </div>
    <div class="total-row main">
        <span>TOTAL</span>
        <span>S/ {{ number_format($order->total, 2) }}</span>
    </div>
</div>

<div class="status-badge">
    @if(in_array($order->status, ['procesando', 'despachado', 'entregado']))
        <span class="status-pagado">✓ PAGADO</span>
    @else
        <span class="status-pendiente">⏳ PENDIENTE DE PAGO</span>
    @endif
</div>

<div class="footer">
    <p>¡Gracias por su compra!</p>
    <p>Conserve este comprobante</p>
    <p style="margin-top:6px; font-size:9px">Autorizado por SUNAT · DIGEMID Reg. N° 12345</p>
    <p style="font-size:9px">Documento generado el {{ now()->format('d/m/Y H:i:s') }}</p>
</div>

<div class="print-btn">
    <button onclick="window.print()">🖨️ Imprimir / Guardar PDF</button>
</div>

</body>
</html>
