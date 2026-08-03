<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presupuesto #{{ $presupuesto->id }} - {{ $user->empresa_nombre ?? $user->nombre }}</title>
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
            border-bottom: 3px solid #a855f7;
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
            background: linear-gradient(135deg, #a855f7, #d946ef);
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
            color: #581c87;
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
            font-size: 28px;
            font-weight: bold;
            color: #a855f7;
            margin-bottom: 5px;
        }
        
        .document-number {
            font-size: 16px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .document-date {
            background: linear-gradient(135deg, #a855f7, #d946ef);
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
        
        .status-aprobado {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .status-rechazado {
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
            color: #581c87;
            border-bottom: 2px solid #e9d5ff;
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
            background: linear-gradient(180deg, #a855f7, #d946ef);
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
            background: #faf5ff;
            border: 1px solid #e9d5ff;
            border-radius: 12px;
            padding: 15px;
        }
        
        .info-box-title {
            font-size: 11px;
            font-weight: 600;
            color: #7c3aed;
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
            background: linear-gradient(135deg, #a855f7, #c084fc);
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
            border-bottom: 1px solid #e9d5ff;
            font-size: 12px;
        }
        
        td:last-child {
            text-align: right;
        }
        
        tr:nth-child(even) {
            background: #faf5ff;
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
            background: #e9d5ff;
            color: #7c3aed;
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
            width: 280px;
            background: linear-gradient(135deg, #faf5ff, #fdf4ff);
            border: 2px solid #e9d5ff;
            border-radius: 12px;
            padding: 20px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e9d5ff;
        }
        
        .total-row:last-child {
            border-bottom: none;
            padding-top: 12px;
            margin-top: 5px;
            border-top: 2px solid #a855f7;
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
            font-size: 14px;
            font-weight: 600;
            color: #581c87;
        }
        
        .grand-total .total-value {
            font-size: 22px;
            font-weight: bold;
            color: #16a34a;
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
        
        /* Términos y condiciones */
        .terms-section {
            background: linear-gradient(135deg, #faf5ff, #f0f9ff);
            border: 1px solid #e9d5ff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .terms-title {
            font-size: 12px;
            font-weight: 600;
            color: #581c87;
            margin-bottom: 10px;
        }
        
        .terms-list {
            font-size: 10px;
            color: #666;
        }
        
        .terms-list li {
            margin: 5px 0;
            padding-left: 15px;
            position: relative;
        }
        
        .terms-list li::before {
            content: '•';
            color: #a855f7;
            position: absolute;
            left: 0;
        }
        
        /* Validez */
        .validity-box {
            text-align: center;
            padding: 15px;
            background: #fef3c7;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        
        .validity-text {
            font-size: 11px;
            color: #92400e;
        }
        
        .validity-date {
            font-size: 14px;
            font-weight: bold;
            color: #d97706;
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
            font-size: 16px;
            color: #a855f7;
            font-weight: 600;
            margin-bottom: 10px;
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
            background: linear-gradient(135deg, #a855f7, #d946ef);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(168, 85, 247, 0.3);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(168, 85, 247, 0.4);
        }
    </style>
</head>
<body>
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
                        <div style="font-size: 11px; color: #a855f7; font-weight: 500;">Pastelería Artesanal</div>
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
                <div class="document-title">PRESUPUESTO</div>
                <div class="document-number">#{{ str_pad($presupuesto->id, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="document-date">
                    📅 {{ $presupuesto->created_at->format('d/m/Y') }}
                </div>
                <br>
                @php
                    $statusClasses = [
                        'aprobado' => 'status-aprobado',
                        'rechazado' => 'status-rechazado',
                        'pendiente' => 'status-pendiente'
                    ];
                    $statusClass = $statusClasses[$presupuesto->estado] ?? 'status-pendiente';
                @endphp
                <span class="status-badge {{ $statusClass }}">
                    {{ strtoupper($presupuesto->estado) }}
                </span>
            </div>
        </div>
        
        {{-- Info del cliente y fechas --}}
        <div class="info-grid">
            <div class="info-box">
                <div class="info-box-title">👤 Datos del Cliente</div>
                <p><span class="label">Nombre:</span> <span class="value">{{ $presupuesto->cliente_nombre }}</span></p>
                @if($presupuesto->cliente_telefono)
                    <p><span class="label">Teléfono:</span> <span class="value">{{ $presupuesto->cliente_telefono }}</span></p>
                @endif
                @if($presupuesto->cliente_email)
                    <p><span class="label">Email:</span> <span class="value">{{ $presupuesto->cliente_email }}</span></p>
                @endif
                @if($presupuesto->cliente_direccion)
                    <p><span class="label">Dirección:</span> <span class="value">{{ $presupuesto->cliente_direccion }}</span></p>
                @endif
            </div>
            
            <div class="info-box">
                <div class="info-box-title">📅 Fechas Importantes</div>
                <p><span class="label">Fecha de Entrega:</span> <span class="value" style="color: #d97706; font-weight: 600;">{{ $presupuesto->fecha_entrega->format('d/m/Y') }}</span></p>
                @if($presupuesto->fecha_evento)
                    <p><span class="label">Fecha del Evento:</span> <span class="value">{{ $presupuesto->fecha_evento->format('d/m/Y') }}</span></p>
                @endif
                <p><span class="label">Fecha de Emisión:</span> <span class="value">{{ $presupuesto->created_at->format('d/m/Y') }}</span></p>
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
                    @foreach($presupuesto->items as $item)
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
                    <span class="total-value">${{ number_format($presupuesto->subtotal, 2) }}</span>
                </div>
                <div class="total-row">
                    <span class="total-label">Cantidad de Productos</span>
                    <span class="total-value">{{ $presupuesto->items->count() }}</span>
                </div>
                <div class="total-row grand-total">
                    <span class="total-label">TOTAL</span>
                    <span class="total-value">${{ number_format($presupuesto->total, 2) }}</span>
                </div>
            </div>
        </div>
        
        {{-- Notas --}}
        @if($presupuesto->notas)
            <div class="notes-box">
                <div class="notes-title">📝 Notas Adicionales</div>
                <div class="notes-content">{{ $presupuesto->notas }}</div>
            </div>
        @endif
        
        {{-- Validez --}}
        <div class="validity-box">
            <div class="validity-text">⏰ Este presupuesto tiene validez de 15 días a partir de su emisión</div>
            <div class="validity-date">Válido hasta: {{ $presupuesto->created_at->addDays(15)->format('d/m/Y') }}</div>
        </div>
        
        {{-- Términos y condiciones --}}
        <div class="terms-section">
            <div class="terms-title">📋 Términos y Condiciones</div>
            <ul class="terms-list">
                <li>Los precios están expresados en moneda local y pueden estar sujetos a cambios.</li>
                <li>Se requiere un anticipo del 50% para confirmar el pedido.</li>
                <li>El saldo restante deberá ser cancelado antes o al momento de la entrega.</li>
                <li>Cancelaciones con menos de 48 horas de anticipación están sujetas a cargos.</li>
                <li>Los diseños y decoraciones pueden variar ligeramente según disponibilidad de materiales.</li>
                <li>Para pedidos especiales o personalizados, consultar tiempos de elaboración.</li>
            </ul>
        </div>
        
        {{-- Footer --}}
        <div class="footer">
            <div class="thank-you">¡Gracias por su preferencia! 🧁</div>
            <p>{{ $user->empresa_nombre ?? $user->nombre }}</p>
            @if($user->empresa_telefono)
                <p>📞 {{ $user->empresa_telefono }}</p>
            @endif
            @if($user->email)
                <p>✉️ {{ $user->email }}</p>
            @endif
            <p style="margin-top: 10px; font-size: 9px;">Documento generado el {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>
</body>
</html>
