import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

// ========================================
// 💰 MÁSCARAS DE MONEDA / CURRENCY MASKS
// ========================================

// Formatea un entero con puntos como separadores de miles (estilo colombiano: 1.000.000)
window.formatMiles = (value) => {
    if (value === '' || value === null || value === undefined) return '';
    const num = parseInt(value);
    if (isNaN(num)) return '';
    if (num === 0) return '0';
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
};

// Convierte un valor formateado con puntos a número entero
window.parseMiles = (value) => {
    if (!value && value !== 0) return 0;
    return parseInt(value.toString().replace(/\./g, '').replace(/\D/g, '')) || 0;
};

/**
 * Formatea un número como moneda (solo para mostrar)
 */
window.formatCurrency = (value) => {
    const num = parseFloat(value) || 0;
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN'
    }).format(num);
};

/**
 * Formatea un número con separadores de miles y decimales
 * @param {number|string} value - Valor a formatear
 * @param {number} decimals - Número de decimales (default: 2)
 * @returns {string} Número formateado
 */
window.formatNumber = (value, decimals = 2) => {
    const num = parseFloat(value) || 0;
    return num.toLocaleString('es-MX', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    });
};

/**
 * Limpia un string de moneda y devuelve el número
 * @param {string} value - Valor formateado
 * @returns {number} Número limpio
 */
window.parseCurrency = (value) => {
    if (typeof value === 'number') return value;
    if (!value) return 0;
    // Remover todo excepto números, punto y coma
    const cleaned = value.toString()
        .replace(/[^0-9.,\-]/g, '')
        .replace(/,/g, ''); // Remover comas (separador de miles)
    return parseFloat(cleaned) || 0;
};

/**
 * Directiva de Alpine.js para input de moneda
 * Uso: <input x-money="variable">
 */
Alpine.directive('money', (el, { expression }, { effect, evaluateLater, evaluate }) => {
    const getValue = evaluateLater(expression);
    const setValue = evaluate(`(val) => { ${expression} = val }`);
    
    let isFocused = false;
    
    // Formatear al perder el foco
    const formatDisplay = (value) => {
        const num = parseCurrency(value);
        return num.toLocaleString('es-MX', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    };
    
    // Sincronizar valor inicial
    effect(() => {
        getValue((value) => {
            if (!isFocused) {
                el.value = formatDisplay(value);
            }
        });
    });
    
    // Al enfocar, mostrar número sin formato
    el.addEventListener('focus', () => {
        isFocused = true;
        getValue((value) => {
            const num = parseCurrency(value);
            el.value = num === 0 ? '' : num.toString();
            el.select();
        });
    });
    
    // Al escribir, solo permitir números y punto
    el.addEventListener('input', (e) => {
        let value = e.target.value;
        // Solo permitir números, punto decimal y signo negativo al inicio
        value = value.replace(/[^0-9.\-]/g, '');
        // Solo un punto decimal
        const parts = value.split('.');
        if (parts.length > 2) {
            value = parts[0] + '.' + parts.slice(1).join('');
        }
        // Limitar a 2 decimales mientras escribe
        if (parts.length === 2 && parts[1].length > 2) {
            value = parts[0] + '.' + parts[1].slice(0, 2);
        }
        e.target.value = value;
        setValue(parseCurrency(value));
    });
    
    // Al perder el foco, formatear
    el.addEventListener('blur', () => {
        isFocused = false;
        getValue((value) => {
            el.value = formatDisplay(value);
        });
    });
});

/**
 * Magic helper para formatear moneda en templates
 * Uso: <span x-text="$money(precio)"></span>
 */
Alpine.magic('money', () => {
    return (value) => {
        const num = parseFloat(value) || 0;
        return '$' + num.toLocaleString('es-MX', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    };
});

/**
 * Componente de input de moneda reutilizable
 */
Alpine.data('moneyInput', (initialValue = 0) => ({
    rawValue: initialValue,
    displayValue: '',
    isFocused: false,
    
    init() {
        this.displayValue = this.format(this.rawValue);
    },
    
    format(value) {
        const num = parseFloat(value) || 0;
        return num.toLocaleString('es-MX', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    },
    
    parse(value) {
        if (typeof value === 'number') return value;
        return parseFloat(value.toString().replace(/[^0-9.\-]/g, '')) || 0;
    },
    
    onFocus() {
        this.isFocused = true;
        this.displayValue = this.rawValue === 0 ? '' : this.rawValue.toString();
        this.$nextTick(() => this.$el.select());
    },
    
    onInput(e) {
        let value = e.target.value.replace(/[^0-9.\-]/g, '');
        const parts = value.split('.');
        if (parts.length > 2) {
            value = parts[0] + '.' + parts.slice(1).join('');
        }
        if (parts.length === 2 && parts[1].length > 2) {
            value = parts[0] + '.' + parts[1].slice(0, 2);
        }
        this.displayValue = value;
        this.rawValue = this.parse(value);
    },
    
    onBlur() {
        this.isFocused = false;
        this.displayValue = this.format(this.rawValue);
    }
}));

// ========================================
// ✅ VALIDACIÓN DE FORMULARIOS — MODAL CUSTOM
// ========================================
Alpine.store('validation', {
    open: false,
    fields: [],
    show(fields) {
        this.fields = fields;
        this.open = true;
    },
    close() {
        this.open = false;
        this.fields = [];
    }
});

// Iniciar Alpine
Alpine.start();

// ========================================
// 🔢 MÁSCARA GLOBAL PARA INPUTS DE MONTO
// ========================================
// Aplica separadores de miles (puntos) automáticamente a los inputs con data-money
document.addEventListener('DOMContentLoaded', () => {
    // Interceptar validación nativa y mostrar modal custom
    document.querySelectorAll('form:not([data-no-validate])').forEach(form => {
        form.setAttribute('novalidate', '');
    });

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (form.hasAttribute('data-no-validate')) return;

        const missing = [];
        form.querySelectorAll('[required]').forEach(field => {
            if (!field.value || !field.value.trim()) {
                const label = form.querySelector(`label[for="${field.id}"]`);
                const name = label
                    ? label.textContent.replace('*', '').trim()
                    : (field.placeholder || field.name || 'Campo requerido');
                if (!missing.includes(name)) missing.push(name);
            }
        });

        if (missing.length > 0) {
            e.preventDefault();
            e.stopImmediatePropagation();
            if (window.Alpine && Alpine.store('validation')) {
                Alpine.store('validation').show(missing);
            }
        }
    }, true);

    const applyMask = (input) => {
        const raw = input.value.replace(/\./g, '').replace(/\D/g, '');
        input.value = raw ? raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    };

    document.querySelectorAll('[data-money]').forEach(input => {
        // Formatear el valor inicial
        if (input.value) applyMask(input);

        input.addEventListener('input', () => applyMask(input));
    });

    // Limpiar los puntos antes de enviar el formulario
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            form.querySelectorAll('[data-money]').forEach(input => {
                input.value = input.value.replace(/\./g, '').replace(/\D/g, '');
            });
        });
    });
});

// ========================================
// 🛠️ HELPERS GLOBALES
// ========================================

window.formatDate = (date) => {
    return new Date(date).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

// Confirmación de eliminación
window.confirmDelete = (message = '¿Estás seguro de eliminar este elemento?') => {
    return confirm(message);
};

// Toast notifications
window.showToast = (message, type = 'success') => {
    const toast = document.createElement('div');
    toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-xl shadow-lg z-50 animate-fade-in ${
        type === 'success' ? 'bg-green-600 text-white' : 
        type === 'error' ? 'bg-red-600 text-white' : 
        'bg-brand-600 text-white'
    }`;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
};
