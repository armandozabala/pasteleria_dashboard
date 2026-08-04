<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receta - {{ $receta->nombre }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
        }
        
        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 20px;
            border-bottom: 3px solid #8B4513;
            margin-bottom: 30px;
        }
        
        .logo-section h1 {
            font-size: 28px;
            color: #8B4513;
            margin-bottom: 5px;
        }
        
        .logo-section p {
            color: #666;
            font-size: 12px;
        }
        
        .company-info {
            text-align: right;
            font-size: 12px;
            color: #666;
        }
        
        .company-info strong {
            color: #8B4513;
            font-size: 14px;
        }
        
        /* Recipe Title */
        .recipe-title {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .recipe-title h2 {
            font-size: 32px;
            color: #2c1810;
            margin-bottom: 10px;
        }
        
        .recipe-title .description {
            color: #666;
            font-style: italic;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Info Cards */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: #FFF8F0;
            border: 1px solid #E8D5C4;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }
        
        .info-card .icon {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .info-card .label {
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-card .value {
            font-size: 18px;
            font-weight: bold;
            color: #8B4513;
        }
        
        /* Sections */
        .section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 18px;
            color: #8B4513;
            border-bottom: 2px solid #E8D5C4;
            padding-bottom: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title .icon {
            font-size: 20px;
        }
        
        /* Ingredients Table */
        .ingredients-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .ingredients-table th {
            background: #8B4513;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .ingredients-table th:last-child {
            text-align: right;
        }
        
        .ingredients-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #E8D5C4;
        }
        
        .ingredients-table td:last-child {
            text-align: right;
            font-weight: 600;
            color: #8B4513;
        }
        
        .ingredients-table tr:nth-child(even) {
            background: #FFF8F0;
        }
        
        .ingredients-table .total-row {
            background: #FFF0E0;
            font-weight: bold;
        }
        
        .ingredients-table .total-row td {
            border-top: 2px solid #8B4513;
        }

        .ingredients-table .subtotal-ing td {
            background: #FFF0E0;
            border-top: 1px solid #E8D5C4;
            border-bottom: 1px dashed #E8D5C4;
            color: #8B4513;
            font-style: italic;
        }

        .ingredients-table .prep-row {
            background: #F5F3FF;
        }

        .ingredients-table .prep-row td:last-child {
            color: #7C3AED;
        }

        .prep-badge {
            display: inline-block;
            background: #EDE9FE;
            color: #7C3AED;
            font-size: 9px;
            padding: 1px 5px;
            border-radius: 3px;
            margin-left: 6px;
            font-weight: bold;
            letter-spacing: 0.5px;
            vertical-align: middle;
            text-transform: uppercase;
        }

        .ingredients-table .subtotal-prep td {
            background: #EDE9FE;
            border-top: 1px solid #C4B5FD;
            color: #7C3AED;
            font-style: italic;
        }

        .cost-row.preparaciones span:last-child {
            color: #7C3AED;
        }
        
        /* Steps */
        .steps-list {
            list-style: none;
        }
        
        .step-item {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            padding: 15px;
            background: #FFF8F0;
            border-radius: 8px;
            border-left: 4px solid #8B4513;
        }
        
        .step-number {
            width: 35px;
            height: 35px;
            background: #8B4513;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
        }
        
        .step-content {
            flex: 1;
        }
        
        .step-time {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }
        
        /* Costs Summary */
        .costs-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .costs-breakdown {
            background: #FFF8F0;
            border: 1px solid #E8D5C4;
            border-radius: 8px;
            padding: 20px;
        }
        
        .cost-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #E8D5C4;
        }
        
        .cost-row:last-child {
            border-bottom: none;
        }
        
        .cost-row.total {
            border-top: 2px solid #8B4513;
            margin-top: 10px;
            padding-top: 15px;
            font-weight: bold;
            font-size: 16px;
        }
        
        .profit-box {
            background: linear-gradient(135deg, #2E7D32 0%, #388E3C 100%);
            color: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }
        
        .profit-box.negative {
            background: linear-gradient(135deg, #C62828 0%, #D32F2F 100%);
        }
        
        .profit-box .label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .profit-box .amount {
            font-size: 32px;
            font-weight: bold;
        }
        
        .profit-box .percentage {
            font-size: 18px;
            margin-top: 5px;
            opacity: 0.9;
        }
        
        /* Footer */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #E8D5C4;
            text-align: center;
            font-size: 11px;
            color: #888;
        }
        
        /* Print Styles */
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
            
            .section {
                page-break-inside: avoid;
            }
        }
        
        /* Print Button */
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #8B4513;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(139, 69, 19, 0.3);
            transition: all 0.3s;
        }
        
        .print-button:hover {
            background: #6B3410;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
        </svg>
        Imprimir / Guardar PDF
    </button>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo-section">
                <h1>🧁 Receta</h1>
                <p>Documento generado el {{ now()->format('d/m/Y H:i') }}</p>
            </div>
            <div class="company-info">
                @if($user->empresa_nombre)
                    <strong>{{ $user->empresa_nombre }}</strong><br>
                @endif
                {{ $user->nombre }}<br>
                {{ $user->email }}
            </div>
        </div>

        <!-- Recipe Title -->
        <div class="recipe-title">
            <h2>{{ $receta->nombre }}</h2>
            @if($receta->descripcion)
                <p class="description">{{ $receta->descripcion }}</p>
            @endif
        </div>

        <!-- Info Cards -->
        <div class="info-grid">
            <div class="info-card">
                <div class="icon">⏱️</div>
                <div class="label">Preparación</div>
                <div class="value">{{ $receta->tiempo_preparacion ?? '-' }} min</div>
            </div>
            <div class="info-card">
                <div class="icon">🕐</div>
                <div class="label">Tiempo Total</div>
                <div class="value">{{ $receta->tiempo_total ?? '-' }} min</div>
            </div>
            <div class="info-card">
                <div class="icon">🍰</div>
                <div class="label">Rendimiento</div>
                <div class="value">{{ $receta->rendimiento_cantidad }} {{ $receta->rendimiento_unidad }}</div>
            </div>
            <div class="info-card">
                <div class="icon">💰</div>
                <div class="label">Precio Venta</div>
                <div class="value">${{ number_format($receta->precio_venta, 2) }}</div>
            </div>
        </div>

        <!-- Ingredients & Preparations -->
        @php
            $totalIngredientes = 0;
            $totalPreparaciones = $receta->preparaciones->sum('pivot.costo');
            $tienePreparaciones = $receta->preparaciones->count() > 0;
            $tieneIngredientes  = $receta->ingredientes->count() > 0;
        @endphp
        <div class="section">
            <h3 class="section-title">
                <span class="icon">📦</span>
                Ingredientes{{ $tienePreparaciones ? ' y Preparaciones' : '' }}
            </h3>
            <table class="ingredients-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Unidad</th>
                        <th>Costo</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Ingredientes --}}
                    @foreach($receta->ingredientes as $ing)
                        @php $totalIngredientes += $ing->pivot->costo; @endphp
                        <tr>
                            <td>{{ $ing->nombre }}</td>
                            <td>{{ (float) $ing->pivot->cantidad }}</td>
                            <td>{{ $ing->pivot->unidad }}</td>
                            <td>${{ number_format($ing->pivot->costo, 2) }}</td>
                        </tr>
                    @endforeach

                    {{-- Subtotal ingredientes (solo si hay los dos tipos) --}}
                    @if($tieneIngredientes && $tienePreparaciones)
                    <tr class="subtotal-ing">
                        <td colspan="3"><em>Subtotal ingredientes</em></td>
                        <td><em>${{ number_format($totalIngredientes, 2) }}</em></td>
                    </tr>
                    @endif

                    {{-- Preparaciones --}}
                    @foreach($receta->preparaciones as $prep)
                    <tr class="prep-row">
                        <td>
                            {{ $prep->nombre }}
                            <span class="prep-badge">Prep</span>
                        </td>
                        <td>{{ (float) $prep->pivot->cantidad }}</td>
                        <td>{{ $prep->pivot->unidad }}</td>
                        <td>${{ number_format($prep->pivot->costo, 2) }}</td>
                    </tr>
                    @endforeach

                    {{-- Subtotal preparaciones (solo si hay los dos tipos) --}}
                    @if($tieneIngredientes && $tienePreparaciones)
                    <tr class="subtotal-prep">
                        <td colspan="3"><em>Subtotal preparaciones</em></td>
                        <td><em>${{ number_format($totalPreparaciones, 2) }}</em></td>
                    </tr>
                    @endif

                    {{-- Total general --}}
                    <tr class="total-row">
                        <td colspan="3">
                            <strong>Total {{ $tienePreparaciones ? 'materias primas' : 'ingredientes' }}</strong>
                        </td>
                        <td><strong>${{ number_format($totalIngredientes + $totalPreparaciones, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Steps -->
        @if($receta->pasos->count() > 0)
        <div class="section">
            <h3 class="section-title">
                <span class="icon">👨‍🍳</span>
                Procedimiento
            </h3>
            <ul class="steps-list">
                @foreach($receta->pasos as $paso)
                    <li class="step-item">
                        <div class="step-number">{{ $paso->numero }}</div>
                        <div class="step-content">
                            {{ $paso->descripcion }}
                            @if($paso->tiempo_estimado)
                                <div class="step-time">⏱️ Tiempo estimado: {{ $paso->tiempo_estimado }} minutos</div>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Costs & Profit -->
        <div class="section">
            <h3 class="section-title">
                <span class="icon">📊</span>
                Análisis de Costos y Ganancias
            </h3>
            <div class="costs-grid">
                @php
                    $costoIngPDF  = $receta->ingredientes->sum('pivot.costo');
                    $costoPrepPDF = $receta->preparaciones->sum('pivot.costo');
                    $costoTotalPDF = $costoIngPDF + $costoPrepPDF
                                   + $receta->costo_mano_obra
                                   + $receta->costo_servicios
                                   + $receta->costo_otros;
                    $ganancia = $receta->precio_venta - $costoTotalPDF;
                    $margen   = $receta->precio_venta > 0 ? ($ganancia / $receta->precio_venta) * 100 : 0;
                @endphp
                <div class="costs-breakdown">
                    <h4 style="margin-bottom: 15px; color: #8B4513;">Desglose de Costos</h4>
                    <div class="cost-row">
                        <span>Ingredientes</span>
                        <span>${{ number_format($costoIngPDF, 2) }}</span>
                    </div>
                    @if($costoPrepPDF > 0)
                    <div class="cost-row preparaciones">
                        <span>Preparaciones</span>
                        <span>${{ number_format($costoPrepPDF, 2) }}</span>
                    </div>
                    @endif
                    <div class="cost-row">
                        <span>Mano de obra</span>
                        <span>${{ number_format($receta->costo_mano_obra, 2) }}</span>
                    </div>
                    <div class="cost-row">
                        <span>Servicios</span>
                        <span>${{ number_format($receta->costo_servicios, 2) }}</span>
                    </div>
                    <div class="cost-row">
                        <span>Otros costos</span>
                        <span>${{ number_format($receta->costo_otros, 2) }}</span>
                    </div>
                    <div class="cost-row total">
                        <span>COSTO TOTAL</span>
                        <span style="color: #C62828;">${{ number_format($costoTotalPDF, 2) }}</span>
                    </div>
                    <div class="cost-row" style="border: none; padding-top: 15px;">
                        <span><strong>Precio de Venta</strong></span>
                        <span style="color: #2E7D32; font-weight: bold;">${{ number_format($receta->precio_venta, 2) }}</span>
                    </div>
                </div>
                <div class="profit-box {{ $ganancia < 0 ? 'negative' : '' }}">
                    <div class="label">Ganancia por Unidad</div>
                    <div class="amount">{{ $ganancia >= 0 ? '+' : '' }}${{ number_format($ganancia, 2) }}</div>
                    <div class="percentage">Margen: {{ number_format($margen, 1) }}%</div>
                    <div style="margin-top: 15px; font-size: 12px; opacity: 0.8;">
                        @if($margen >= 30)
                            ✅ Excelente margen de ganancia
                        @elseif($margen >= 15)
                            ⚠️ Margen aceptable
                        @else
                            ❌ Margen bajo
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Este documento fue generado automáticamente desde el sistema de gestión de pastelería.</p>
            <p style="margin-top: 5px;">
                @if($user->empresa_nombre)
                    {{ $user->empresa_nombre }} • 
                @endif
                {{ $user->email }} • {{ now()->format('d/m/Y H:i') }}
            </p>
        </div>
    </div>

    <script>
        // Auto focus para imprimir
        window.onload = function() {
            // Si viene de un link directo, sugerir imprimir
            if (document.referrer) {
                // Usuario vino de otra página
            }
        }
    </script>
</body>
</html>
