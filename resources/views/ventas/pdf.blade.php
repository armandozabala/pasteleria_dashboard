<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura #{{ $venta->id }} - {{ $user->empresa_nombre ?? $user->nombre }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
        }
        
        /* Header con logo */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #f59e0b;
            padding-bottom: 25px;
            margin-bottom: 30px;
        }
        
        .company-info {
            flex: 1;
        }
        
        .company-logo {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            margin-bottom: 10px;
        }
        
        .company-logo-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f59e0b, #ea580c);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #92400e;
            margin-bottom: 5px;
        }
        
        .company-details {
            font-size: 11px;
            color: #666;
        }
        
        .company-details p {
            margin: 2px 0;
        }
        
        .document-info {
            text-align: right;
        }
        
        .document-title {
            font-size: 32px;
            font-weight: bold;
            color: #f59e0b;
            margin-bottom: 5px;
            letter-spacing: 2px;
        }
        
        .document-number {
            font-size: 16px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .document-date {
            background: linear-gradient(135deg, #f59e0b, #ea580c);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .status-pendiente {
            background: #fef3c7;
            color: #d97706;
        }
        
        .status-completada {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .status-cancelada {
            background: #fee2e2;
            color: #dc2626;
        }
        
        /* Secciones */
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #92400e;
            border-bottom: 2px solid #fde68a;
            padding-bottom: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .section-title::before {
            content: '';
            width: 4px;
            height: 16px;
            background: linear-gradient(180deg, #f59e0b, #ea580c);
            border-radius: 2px;
        }
        
        /* Info boxes */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .info-box {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 12px;
            padding: 15px;
        }
        
        .info-box-title {
            font-size: 11px;
            font-weight: 600;
            color: #b45309;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }
        
        .info-box p {
            margin: 5px 0;
            font-size: 12px;
        }
        
        .info-box .label {
            color: #666;
            font-size: 10px;
        }
        
        .info-box .value {
            color: #333;
            font-weight: 500;
        }
        
        /* Tabla de productos */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        th:first-child {
            border-radius: 8px 0 0 0;
        }
        
        th:last-child {
            border-radius: 0 8px 0 0;
            text-align: right;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #fde68a;
            font-size: 12px;
        }
        
        td:last-child {
            text-align: right;
        }
        
        tr:nth-child(even) {
            background: #fffbeb;
        }
        
        .product-name {
            font-weight: 600;
            color: #333;
        }
        
        .product-desc {
            font-size: 10px;
            color: #666;
            margin-top: 3px;
        }
        
        .qty-badge {
            background: #fde68a;
            color: #b45309;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .price {
            color: #16a34a;
            font-weight: 600;
        }
        
        /* Totales */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 25px;
        }
        
        .totals-box {
            width: 300px;
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
            border: 2px solid #fde68a;
            border-radius: 12px;
            padding: 20px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #fde68a;
        }
        
        .total-row:last-child {
            border-bottom: none;
            padding-top: 12px;
            margin-top: 5px;
            border-top: 2px solid #f59e0b;
        }
        
        .total-label {
            color: #666;
            font-size: 12px;
        }
        
        .total-value {
            font-weight: 600;
            color: #333;
        }
        
        .grand-total .total-label {
            font-size: 16px;
            font-weight: 600;
            color: #92400e;
        }
        
        .grand-total .total-value {
            font-size: 24px;
            font-weight: bold;
            color: #16a34a;
        }
        
        /* Método de pago */
        .payment-box {
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .payment-icon {
            width: 50px;
            height: 50px;
            background: #10b981;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }
        
        .payment-info .payment-label {
            font-size: 10px;
            color: #059669;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .payment-info .payment-method {
            font-size: 16px;
            font-weight: 600;
            color: #065f46;
            text-transform: capitalize;
        }
        
        /* Notas */
        .notes-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 25px;
        }
        
        .notes-title {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        
        .notes-content {
            font-size: 12px;
            color: #475569;
            line-height: 1.6;
        }
        
        /* Info adicional */
        .info-strip {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-around;
            text-align: center;
        }
        
        .info-strip-item {
            flex: 1;
        }
        
        .info-strip-label {
            font-size: 9px;
            color: #0369a1;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-strip-value {
            font-size: 13px;
            font-weight: 600;
            color: #0c4a6e;
            margin-top: 3px;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #9ca3af;
            font-size: 10px;
        }
        
        .footer p {
            margin: 3px 0;
        }
        
        .thank-you {
            font-size: 18px;
            color: #f59e0b;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .legal-text {
            font-size: 9px;
            color: #9ca3af;
            margin-top: 15px;
            padding: 10px;
            background: #f9fafb;
            border-radius: 8px;
        }
        
        /* Print */
        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            
            .container {
                padding: 20px;
            }
            
            .no-print {
                display: none !important;
            }
        }
        
        /* Botón imprimir */
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #f59e0b, #ea580c);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        }
        
        /* Watermark para completada */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100px;
            font-weight: bold;
            opacity: 0.05;
            pointer-events: none;
            z-index: 0;
        }
        
        .watermark-pagado {
            color: #16a34a;
        }
        
        .watermark-cancelada {
            color: #dc2626;
        }
    </style>
</head>
<body>
    @if($venta->estado === 'completada')
        <div class="watermark watermark-pagado">PAGADO</div>
    @elseif($venta->estado === 'cancelada')
        <div class="watermark watermark-cancelada">CANCELADA</div>
    @endif

    <button onclick="window.print()" class="print-btn no-print">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
        </svg>
        Imprimir / Guardar PDF
    </button>
    
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <div class="company-info">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                    @php
                        $logoUrl = null;
                        if ($user->empresa_logo) {
                            if (str_starts_with($user->empresa_logo, '/uploads/') || str_starts_with($user->empresa_logo, 'uploads/')) {
                                $logoUrl = asset(ltrim($user->empresa_logo, '/'));
                            } elseif (str_starts_with($user->empresa_logo, '/storage/') || str_starts_with($user->empresa_logo, 'storage/')) {
                                $logoUrl = asset(ltrim($user->empresa_logo, '/'));
                            } else {
                                $logoUrl = asset('storage/' . $user->empresa_logo);
                            }
                        }
                    @endphp
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" 
                             alt="{{ $user->empresa_nombre }}" 
                             class="company-logo"
                             style="margin-bottom: 0;"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="company-logo-placeholder" style="display: none; margin-bottom: 0;">
                            {{ strtoupper(substr($user->empresa_nombre ?? $user->nombre, 0, 1)) }}
                        </div>
                    @else
                        <div class="company-logo-placeholder" style="margin-bottom: 0;">
                            {{ strtoupper(substr($user->empresa_nombre ?? $user->nombre, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <div class="company-name" style="margin-bottom: 0;">{{ $user->empresa_nombre ?? $user->nombre }}</div>
                        <div style="font-size: 11px; color: #f59e0b; font-weight: 500;">Pastelería Artesanal</div>
                    </div>
                </div>
                <div class="company-details">
                    @if($user->empresa_direccion)
                        <p>📍 {{ $user->empresa_direccion }}</p>
                    @endif
                    @if($user->empresa_telefono)
                        <p>📞 {{ $user->empresa_telefono }}</p>
                    @endif
                    @if($user->email)
                        <p>✉️ {{ $user->email }}</p>
                    @endif
                </div>
            </div>
            
            <div class="document-info">
                <div class="document-title">FACTURA</div>
                <div class="document-number">#{{ str_pad($venta->id, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="document-date">
                    📅 {{ $venta->fecha_venta ? $venta->fecha_venta->format('d/m/Y') : $venta->created_at->format('d/m/Y') }}
                </div>
                <br>
                @php
                    $statusClasses = [
                        'completada' => 'status-completada',
                        'cancelada' => 'status-cancelada',
                        'pendiente' => 'status-pendiente'
                    ];
                    $statusClass = $statusClasses[$venta->estado] ?? 'status-pendiente';
                    $statusLabels = [
                        'completada' => 'PAGADA',
                        'cancelada' => 'CANCELADA',
                        'pendiente' => 'PENDIENTE'
                    ];
                    $statusLabel = $statusLabels[$venta->estado] ?? 'PENDIENTE';
                @endphp
                <span class="status-badge {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
            </div>
        </div>
        
        {{-- Info del cliente y venta --}}
        <div class="info-grid">
            <div class="info-box">
                <div class="info-box-title">👤 Datos del Cliente</div>
                <p><span class="label">Nombre:</span> <span class="value">{{ $venta->cliente_nombre }}</span></p>
                @if($venta->cliente_telefono)
                    <p><span class="label">Teléfono:</span> <span class="value">{{ $venta->cliente_telefono }}</span></p>
                @endif
                @if($venta->cliente_email)
                    <p><span class="label">Email:</span> <span class="value">{{ $venta->cliente_email }}</span></p>
                @endif
                @if($venta->cliente_direccion)
                    <p><span class="label">Dirección:</span> <span class="value">{{ $venta->cliente_direccion }}</span></p>
                @endif
            </div>
            
            <div class="info-box">
                <div class="info-box-title">📅 Información de Venta</div>
                <p><span class="label">Fecha de Venta:</span> <span class="value">{{ $venta->fecha_venta ? $venta->fecha_venta->format('d/m/Y') : $venta->created_at->format('d/m/Y') }}</span></p>
                <p><span class="label">Fecha de Entrega:</span> <span class="value" style="color: #d97706; font-weight: 600;">{{ $venta->fecha_entrega->format('d/m/Y') }}</span></p>
                @if($venta->metodo_pago)
                    <p><span class="label">Método de Pago:</span> <span class="value" style="text-transform: capitalize;">{{ $venta->metodo_pago }}</span></p>
                @endif
            </div>
        </div>
        
        {{-- Tabla de productos --}}
        <div class="section">
            <h3 class="section-title">Detalle de Productos</h3>
            <table>
                <thead>
                    <tr>
                        <th style="width: 45%;">Producto</th>
                        <th style="width: 15%; text-align: center;">Cantidad</th>
                        <th style="width: 20%; text-align: right;">Precio Unit.</th>
                        <th style="width: 20%;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($venta->items as $item)
                        <tr>
                            <td>
                                <div class="product-name">{{ $item->nombre }}</div>
                                @if($item->descripcion)
                                    <div class="product-desc">{{ $item->descripcion }}</div>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <span class="qty-badge">{{ $item->cantidad }}</span>
                            </td>
                            <td style="text-align: right;">${{ number_format($item->precio_unitario, 2) }}</td>
                            <td class="price">${{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        {{-- Totales --}}
        <div class="totals-section">
            <div class="totals-box">
                <div class="total-row">
                    <span class="total-label">Subtotal</span>
                    <span class="total-value">${{ number_format($venta->subtotal, 2) }}</span>
                </div>
                <div class="total-row">
                    <span class="total-label">Productos</span>
                    <span class="total-value">{{ $venta->items->count() }} item(s)</span>
                </div>
                <div class="total-row">
                    <span class="total-label">Unidades Totales</span>
                    <span class="total-value">{{ $venta->items->sum('cantidad') }}</span>
                </div>
                <div class="total-row grand-total">
                    <span class="total-label">TOTAL</span>
                    <span class="total-value">${{ number_format($venta->total, 2) }}</span>
                </div>
            </div>
        </div>
        
        {{-- Método de pago destacado --}}
        @if($venta->metodo_pago)
            <div class="payment-box">
                <div class="payment-icon">
                    @if($venta->metodo_pago === 'efectivo')
                        💵
                    @elseif($venta->metodo_pago === 'transferencia')
                        🏦
                    @elseif($venta->metodo_pago === 'tarjeta')
                        💳
                    @else
                        💰
                    @endif
                </div>
                <div class="payment-info">
                    <div class="payment-label">Método de Pago</div>
                    <div class="payment-method">{{ $venta->metodo_pago }}</div>
                </div>
            </div>
        @endif
        
        {{-- Notas --}}
        @if($venta->notas)
            <div class="notes-box">
                <div class="notes-title">📝 Notas</div>
                <div class="notes-content">{{ $venta->notas }}</div>
            </div>
        @endif
        
        {{-- Info strip --}}
        <div class="info-strip">
            <div class="info-strip-item">
                <div class="info-strip-label">Factura N°</div>
                <div class="info-strip-value">#{{ str_pad($venta->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="info-strip-item">
                <div class="info-strip-label">Fecha Emisión</div>
                <div class="info-strip-value">{{ $venta->created_at->format('d/m/Y') }}</div>
            </div>
            <div class="info-strip-item">
                <div class="info-strip-label">Estado</div>
                <div class="info-strip-value" style="color: {{ $venta->estado === 'completada' ? '#16a34a' : ($venta->estado === 'cancelada' ? '#dc2626' : '#d97706') }};">
                    {{ $statusLabel }}
                </div>
            </div>
        </div>
        
        {{-- Footer --}}
        <div class="footer">
            <div class="thank-you">¡Gracias por su compra! 🧁</div>
            <p>{{ $user->empresa_nombre ?? $user->nombre }}</p>
            @if($user->empresa_telefono)
                <p>📞 {{ $user->empresa_telefono }}</p>
            @endif
            @if($user->email)
                <p>✉️ {{ $user->email }}</p>
            @endif
            
            <div class="legal-text">
                Este documento es un comprobante de venta. Conserve esta factura como comprobante de su compra.<br>
                Documento generado el {{ now()->format('d/m/Y H:i') }}
            </div>
        </div>
    </div>
</body>
</html>
