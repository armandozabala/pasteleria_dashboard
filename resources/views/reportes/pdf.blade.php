<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte - {{ $user->empresa_nombre ?? $user->nombre }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #4a3728;
            background-color: #e8dcc8;
            background-image: repeating-linear-gradient(-45deg, rgba(160,120,60,0.04) 0px, rgba(160,120,60,0.04) 1px, transparent 1px, transparent 10px);
        }

        .container {
            max-width: 820px;
            margin: 30px auto;
            padding: 36px;
            background-color: #fdf6ef;
            background-image: repeating-linear-gradient(-45deg, rgba(160,120,60,0.025) 0px, rgba(160,120,60,0.025) 1px, transparent 1px, transparent 8px);
            box-shadow: 5px 5px 20px rgba(0,0,0,0.2), -2px -2px 8px rgba(0,0,0,0.07);
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #d4b896;
            padding-bottom: 20px;
            margin-bottom: 28px;
        }

        .logo-section h1 {
            font-size: 22px;
            font-weight: 700;
            color: #4a3728;
            margin-bottom: 4px;
        }

        .logo-section p { color: #8a7060; font-size: 11px; }

        .report-info { text-align: right; }

        .report-info h2 {
            font-size: 16px;
            font-weight: 600;
            color: #a855f7;
            margin-bottom: 6px;
        }

        .report-info .date-range {
            background-color: #fce8f3;
            color: #7c3aed;
            padding: 5px 12px;
            border-left: 3px solid #a855f7;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 28px;
        }

        .stat-box {
            background-color: #fce8f3;
            background-image: repeating-linear-gradient(-45deg, rgba(200,100,150,0.03) 0px, rgba(200,100,150,0.03) 1px, transparent 1px, transparent 6px);
            border: none;
            padding: 14px 12px;
            text-align: center;
            box-shadow: 2px 2px 6px rgba(0,0,0,0.12);
        }

        .stat-box .value { font-size: 20px; font-weight: 700; color: #581c87; }
        .stat-box .label { font-size: 9px; color: #8a7060; margin-top: 3px; }
        .stat-box.green .value { color: #16a34a; }
        .stat-box.amber .value { color: #d97706; }
        .stat-box.sky   .value { color: #0284c7; }

        /* Section */
        .section { margin-bottom: 24px; }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #4a3728;
            border-bottom: 2px solid #d4b896;
            padding-bottom: 6px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 14px;
            background-color: #a855f7;
        }

        /* Tables */
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }

        th, td { padding: 9px 11px; text-align: left; }

        th {
            background-color: #f5e6d8;
            font-size: 11px;
            font-weight: 600;
            color: #4a3728;
            border-bottom: 2px solid #d4b896;
        }

        td { font-size: 11px; border-bottom: 1px solid rgba(212,184,150,0.4); }

        .text-right  { text-align: right; }
        .text-center { text-align: center; }
        .text-green  { color: #16a34a; }
        .text-red    { color: #dc2626; }
        .text-brand  { color: #a855f7; }
        .font-bold   { font-weight: 600; }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            font-size: 10px;
            font-weight: 600;
            border-left: 2px solid currentColor;
        }

        .badge-success { background: #dcfce7; color: #16a34a; }
        .badge-warning { background: #fef3c7; color: #d97706; }
        .badge-danger  { background: #fee2e2; color: #dc2626; }

        /* Comparison Box */
        .comparison-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .comparison-box {
            background-color: #fce8f3;
            background-image: repeating-linear-gradient(-45deg, rgba(200,100,150,0.03) 0px, rgba(200,100,150,0.03) 1px, transparent 1px, transparent 6px);
            border: none;
            padding: 14px;
            box-shadow: 2px 2px 6px rgba(0,0,0,0.1);
        }

        .comparison-box .title { font-size: 10px; color: #8a7060; margin-bottom: 8px; }
        .comparison-box .values { display: flex; justify-content: space-between; align-items: center; }
        .comparison-box .current { font-size: 20px; font-weight: 700; color: #4a3728; }

        .comparison-box .change {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 8px;
            border-left: 2px solid currentColor;
        }

        .comparison-box .change.positive { background: #dcfce7; color: #16a34a; }
        .comparison-box .change.negative { background: #fee2e2; color: #dc2626; }

        /* Two Column Layout */
        .two-columns { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }

        /* Summary box */
        .summary-box {
            background-color: #fce8f3;
            background-image: repeating-linear-gradient(-45deg, rgba(200,100,150,0.03) 0px, rgba(200,100,150,0.03) 1px, transparent 1px, transparent 6px);
            padding: 20px;
            margin-top: 28px;
            box-shadow: 2px 2px 6px rgba(0,0,0,0.1);
        }

        .summary-box h3 { color: #4a3728; margin-bottom: 14px; font-size: 13px; font-weight: 700; }

        .summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; text-align: center; }

        /* Footer */
        .footer {
            margin-top: 36px;
            padding-top: 16px;
            border-top: 2px solid #d4b896;
            text-align: center;
            color: #8a7060;
            font-size: 10px;
        }

        /* Print button */
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #a855f7;
            color: white;
            border: none;
            padding: 10px 22px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 3px 3px 0 rgba(0,0,0,0.25);
            z-index: 1000;
            border-radius: 0;
        }

        .print-btn:hover { transform: translate(1px, 1px); box-shadow: 2px 2px 0 rgba(0,0,0,0.25); }

        @media print {
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; background: #fdf6ef; }
            .container { margin: 0; box-shadow: none; }
            .no-print { display: none; }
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
        <div class="summary-box">
            <h3>Resumen Ejecutivo</h3>
            <div class="summary-grid">
                <div>
                    <div style="font-size: 22px; font-weight: 700; color: #16a34a;">${{ number_format($stats['totalVentas'], 2) }}</div>
                    <div style="font-size: 10px; color: #8a7060; margin-top: 3px;">Ingresos Totales</div>
                </div>
                <div>
                    <div style="font-size: 22px; font-weight: 700; color: #a855f7;">{{ $stats['cantidadVentas'] }}</div>
                    <div style="font-size: 10px; color: #8a7060; margin-top: 3px;">Ventas Realizadas</div>
                </div>
                <div>
                    <div style="font-size: 22px; font-weight: 700; color: #0ea5e9;">{{ $stats['tasaConversion'] }}%</div>
                    <div style="font-size: 10px; color: #8a7060; margin-top: 3px;">Conversión</div>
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
