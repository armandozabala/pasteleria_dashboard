<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte - {{ $user->empresa_nombre ?? $user->nombre }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            background: #fff;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
        }
        
        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #a855f7;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .logo-section h1 {
            font-size: 24px;
            color: #581c87;
            margin-bottom: 5px;
        }
        
        .logo-section p {
            color: #666;
            font-size: 11px;
        }
        
        .report-info {
            text-align: right;
        }
        
        .report-info h2 {
            font-size: 18px;
            color: #a855f7;
            margin-bottom: 5px;
        }
        
        .report-info .date-range {
            background: linear-gradient(135deg, #a855f7, #d946ef);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-box {
            background: linear-gradient(135deg, #faf5ff, #fdf4ff);
            border: 1px solid #e9d5ff;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
        }
        
        .stat-box .value {
            font-size: 22px;
            font-weight: bold;
            color: #581c87;
        }
        
        .stat-box .label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-box.green .value { color: #16a34a; }
        .stat-box.amber .value { color: #d97706; }
        .stat-box.sky .value { color: #0284c7; }
        
        /* Section */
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
        
        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        th, td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        th {
            background: #faf5ff;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #581c87;
        }
        
        td {
            font-size: 11px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-green { color: #16a34a; }
        .text-red { color: #dc2626; }
        .text-brand { color: #a855f7; }
        
        .font-bold { font-weight: 600; }
        
        /* Badge */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 500;
        }
        
        .badge-success {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .badge-warning {
            background: #fef3c7;
            color: #d97706;
        }
        
        .badge-danger {
            background: #fee2e2;
            color: #dc2626;
        }
        
        /* Comparison Box */
        .comparison-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .comparison-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
        }
        
        .comparison-box .title {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        
        .comparison-box .values {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .comparison-box .current {
            font-size: 20px;
            font-weight: bold;
            color: #581c87;
        }
        
        .comparison-box .change {
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 15px;
        }
        
        .comparison-box .change.positive {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .comparison-box .change.negative {
            background: #fee2e2;
            color: #dc2626;
        }
        
        /* Two Column Layout */
        .two-columns {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        /* Footer */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #9ca3af;
            font-size: 10px;
        }
        
        /* Print styles */
        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            
            .container {
                padding: 20px;
            }
            
            .no-print {
                display: none;
            }
        }
        
        /* Print button */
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
        }
        
        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(168, 85, 247, 0.4);
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="print-btn no-print">
        🖨️ Imprimir / Guardar PDF
    </button>
    
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <div class="logo-section">
                <h1>🧁 {{ $user->empresa_nombre ?? $user->nombre }}</h1>
                <p>{{ $user->empresa_direccion ?? 'Sistema de Gestión de Pastelería' }}</p>
                @if($user->empresa_telefono)
                    <p>📞 {{ $user->empresa_telefono }}</p>
                @endif
            </div>
            <div class="report-info">
                <h2>Reporte de Gestión</h2>
                <p class="date-range">
                    📅 {{ $fechaInicio->format('d/m/Y') }} - {{ $fechaFin->format('d/m/Y') }}
                </p>
                <p style="margin-top: 10px; color: #666; font-size: 10px;">
                    Generado: {{ now()->format('d/m/Y H:i') }}
                </p>
            </div>
        </div>
        
        {{-- Comparativa --}}
        <div class="comparison-grid">
            <div class="comparison-box">
                <div class="title">Ingresos del Período</div>
                <div class="values">
                    <span class="current">${{ number_format($stats['totalVentas'], 2) }}</span>
                    <span class="change {{ $comparativa['cambioVentas'] >= 0 ? 'positive' : 'negative' }}">
                        {{ $comparativa['cambioVentas'] >= 0 ? '+' : '' }}{{ $comparativa['cambioVentas'] }}%
                    </span>
                </div>
                <p style="font-size: 10px; color: #666; margin-top: 5px;">
                    vs ${{ number_format($comparativa['ventasAnterior'], 2) }} período anterior
                </p>
            </div>
            
            <div class="comparison-box">
                <div class="title">Número de Ventas</div>
                <div class="values">
                    <span class="current">{{ $stats['cantidadVentas'] }}</span>
                    <span class="change {{ $comparativa['cambioCantidad'] >= 0 ? 'positive' : 'negative' }}">
                        {{ $comparativa['cambioCantidad'] >= 0 ? '+' : '' }}{{ $comparativa['cambioCantidad'] }}%
                    </span>
                </div>
                <p style="font-size: 10px; color: #666; margin-top: 5px;">
                    vs {{ $comparativa['cantidadAnterior'] }} período anterior
                </p>
            </div>
        </div>
        
        {{-- Stats Grid --}}
        <div class="stats-grid">
            <div class="stat-box green">
                <div class="value">${{ number_format($stats['ticketPromedio'], 2) }}</div>
                <div class="label">Ticket Promedio</div>
            </div>
            <div class="stat-box amber">
                <div class="value">{{ $stats['totalPresupuestos'] }}</div>
                <div class="label">Presupuestos</div>
            </div>
            <div class="stat-box">
                <div class="value">{{ $stats['tasaConversion'] }}%</div>
                <div class="label">Tasa Conversión</div>
            </div>
            <div class="stat-box sky">
                <div class="value">{{ $stats['recetas'] }}</div>
                <div class="label">Recetas Activas</div>
            </div>
        </div>
        
        {{-- Two Column Layout --}}
        <div class="two-columns">
            {{-- Top Productos --}}
            <div class="section">
                <h3 class="section-title">Productos Más Vendidos</h3>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Producto</th>
                            <th class="text-center">Cant.</th>
                            <th class="text-right">Ingresos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProductos->take(8) as $index => $producto)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="font-bold">{{ Str::limit($producto->nombre, 25) }}</td>
                                <td class="text-center">{{ $producto->cantidad }}</td>
                                <td class="text-right text-green">${{ number_format($producto->ingresos, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Sin datos</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Clientes Frecuentes --}}
            <div class="section">
                <h3 class="section-title">Clientes Frecuentes</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th class="text-center">Compras</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientesFrecuentes->take(8) as $cliente)
                            <tr>
                                <td class="font-bold">{{ Str::limit($cliente->cliente_nombre, 20) }}</td>
                                <td class="text-center">{{ $cliente->total_compras }}</td>
                                <td class="text-right text-green">${{ number_format($cliente->total_gastado, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Sin datos</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- Rentabilidad de Recetas --}}
        <div class="section">
            <h3 class="section-title">Rentabilidad por Receta (Top 10)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Receta</th>
                        <th class="text-right">Costo</th>
                        <th class="text-right">Precio Venta</th>
                        <th class="text-right">Ganancia</th>
                        <th class="text-center">Margen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentabilidadRecetas as $receta)
                        <tr>
                            <td class="font-bold">{{ Str::limit($receta->nombre, 30) }}</td>
                            <td class="text-right">${{ number_format($receta->costo_total, 2) }}</td>
                            <td class="text-right">${{ number_format($receta->precio_venta, 2) }}</td>
                            <td class="text-right text-green">${{ number_format($receta->ganancia, 2) }}</td>
                            <td class="text-center">
                                <span class="badge {{ $receta->margen_ganancia >= 50 ? 'badge-success' : ($receta->margen_ganancia >= 30 ? 'badge-warning' : 'badge-danger') }}">
                                    {{ number_format($receta->margen_ganancia, 1) }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Sin recetas registradas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Resumen --}}
        <div class="section" style="background: linear-gradient(135deg, #faf5ff, #fdf4ff); padding: 20px; border-radius: 12px; margin-top: 30px;">
            <h3 style="color: #581c87; margin-bottom: 15px; font-size: 14px;">📊 Resumen Ejecutivo</h3>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; text-align: center;">
                <div>
                    <div style="font-size: 24px; font-weight: bold; color: #16a34a;">${{ number_format($stats['totalVentas'], 2) }}</div>
                    <div style="font-size: 10px; color: #666;">Ingresos Totales</div>
                </div>
                <div>
                    <div style="font-size: 24px; font-weight: bold; color: #a855f7;">{{ $stats['cantidadVentas'] }}</div>
                    <div style="font-size: 10px; color: #666;">Ventas Realizadas</div>
                </div>
                <div>
                    <div style="font-size: 24px; font-weight: bold; color: #0ea5e9;">{{ $stats['tasaConversion'] }}%</div>
                    <div style="font-size: 10px; color: #666;">Conversión</div>
                </div>
            </div>
        </div>
        
        {{-- Footer --}}
        <div class="footer">
            <p>Reporte generado automáticamente por Sistema de Gestión de Pastelería</p>
            <p style="margin-top: 5px;">{{ $user->empresa_nombre ?? $user->nombre }} • {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
