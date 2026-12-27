/**
 * Device Fingerprinting para detección de multi-cuentas
 * Genera un fingerprint único basado en características del navegador/dispositivo
 */

class DeviceFingerprinter {
    constructor() {
        this.components = {};
    }

    /**
     * Recopilar todas las huellas del dispositivo
     */
    async collect() {
        this.components = {
            userAgent: navigator.userAgent,
            language: navigator.language || navigator.userLanguage,
            languages: navigator.languages ? navigator.languages.join(',') : '',
            platform: navigator.platform,
            screenResolution: `${screen.width}x${screen.height}x${screen.colorDepth}`,
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
            timezoneOffset: new Date().getTimezoneOffset(),
            cookiesEnabled: navigator.cookieEnabled,
            doNotTrack: navigator.doNotTrack || 'unspecified',
            hardwareConcurrency: navigator.hardwareConcurrency || 'unknown',
            deviceMemory: navigator.deviceMemory || 'unknown',
            maxTouchPoints: navigator.maxTouchPoints || 0,
        };

        // Canvas fingerprint
        this.components.canvasHash = await this.getCanvasFingerprint();
        
        // WebGL fingerprint
        this.components.webglHash = this.getWebGLFingerprint();
        
        // Audio fingerprint (simplificado)
        this.components.audioHash = await this.getAudioFingerprint();
        
        // Fonts detection (algunos comunes)
        this.components.fontsHash = this.detectFonts();

        return this.components;
    }

    /**
     * Generar hash del fingerprint
     */
    async generateHash() {
        const data = await this.collect();
        const str = JSON.stringify(data);
        
        // Usar SubtleCrypto si está disponible
        if (window.crypto && window.crypto.subtle) {
            const encoder = new TextEncoder();
            const dataBuffer = encoder.encode(str);
            const hashBuffer = await crypto.subtle.digest('SHA-256', dataBuffer);
            const hashArray = Array.from(new Uint8Array(hashBuffer));
            return hashArray.map(b => b.toString(16).padStart(2, '0')).join('');
        }
        
        // Fallback simple hash
        return this.simpleHash(str);
    }

    /**
     * Hash simple como fallback
     */
    simpleHash(str) {
        let hash = 0;
        for (let i = 0; i < str.length; i++) {
            const char = str.charCodeAt(i);
            hash = ((hash << 5) - hash) + char;
            hash = hash & hash;
        }
        return Math.abs(hash).toString(16).padStart(16, '0');
    }

    /**
     * Canvas fingerprint
     */
    async getCanvasFingerprint() {
        try {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            canvas.width = 200;
            canvas.height = 50;
            
            // Texto con diferentes estilos
            ctx.textBaseline = 'top';
            ctx.font = '14px Arial';
            ctx.fillStyle = '#f60';
            ctx.fillRect(125, 1, 62, 20);
            ctx.fillStyle = '#069';
            ctx.fillText('Elitmaster Academy 🎓', 2, 15);
            ctx.fillStyle = 'rgba(102, 204, 0, 0.7)';
            ctx.fillText('Device Fingerprint', 4, 17);
            
            return canvas.toDataURL().slice(-50);
        } catch (e) {
            return 'canvas_error';
        }
    }

    /**
     * WebGL fingerprint
     */
    getWebGLFingerprint() {
        try {
            const canvas = document.createElement('canvas');
            const gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
            
            if (!gl) return 'webgl_not_supported';
            
            const debugInfo = gl.getExtension('WEBGL_debug_renderer_info');
            const vendor = debugInfo ? gl.getParameter(debugInfo.UNMASKED_VENDOR_WEBGL) : 'unknown';
            const renderer = debugInfo ? gl.getParameter(debugInfo.UNMASKED_RENDERER_WEBGL) : 'unknown';
            
            return `${vendor}|${renderer}`;
        } catch (e) {
            return 'webgl_error';
        }
    }

    /**
     * Audio fingerprint (simplificado)
     */
    async getAudioFingerprint() {
        try {
            const AudioContext = window.AudioContext || window.webkitAudioContext;
            if (!AudioContext) return 'audio_not_supported';
            
            const context = new AudioContext();
            const oscillator = context.createOscillator();
            const analyser = context.createAnalyser();
            const gain = context.createGain();
            
            oscillator.type = 'triangle';
            oscillator.frequency.setValueAtTime(10000, context.currentTime);
            
            gain.gain.setValueAtTime(0, context.currentTime);
            
            oscillator.connect(analyser);
            analyser.connect(gain);
            gain.connect(context.destination);
            
            oscillator.start(0);
            
            const frequencyData = new Float32Array(analyser.frequencyBinCount);
            analyser.getFloatFrequencyData(frequencyData);
            
            oscillator.stop();
            context.close();
            
            // Sumar algunos valores para crear un hash
            const sum = frequencyData.slice(0, 10).reduce((a, b) => a + b, 0);
            return sum.toFixed(2);
        } catch (e) {
            return 'audio_error';
        }
    }

    /**
     * Detectar algunas fuentes instaladas
     */
    detectFonts() {
        const testFonts = [
            'Arial', 'Verdana', 'Times New Roman', 'Courier New', 
            'Georgia', 'Palatino', 'Comic Sans MS', 'Impact',
            'Lucida Console', 'Tahoma', 'Trebuchet MS'
        ];
        
        const baseFonts = ['monospace', 'sans-serif', 'serif'];
        const testString = 'mmmmmmmmmmlli';
        const testSize = '72px';
        
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        
        const getWidth = (font) => {
            ctx.font = `${testSize} ${font}`;
            return ctx.measureText(testString).width;
        };
        
        const baseWidths = baseFonts.map(getWidth);
        
        const detected = testFonts.filter(font => {
            return baseFonts.some((base, i) => {
                ctx.font = `${testSize} "${font}", ${base}`;
                return ctx.measureText(testString).width !== baseWidths[i];
            });
        });
        
        return detected.join(',');
    }

    /**
     * Obtener datos para enviar al servidor
     */
    async getData() {
        const components = await this.collect();
        const hash = await this.generateHash();
        
        return {
            fingerprint_hash: hash,
            user_agent: components.userAgent,
            screen_resolution: components.screenResolution,
            timezone: components.timezone,
            language: components.language,
            platform: components.platform,
            canvas_hash: components.canvasHash,
            webgl_hash: components.webglHash,
            audio_hash: components.audioHash,
            fonts_hash: components.fontsHash,
        };
    }
}

// Exportar globalmente
window.DeviceFingerprinter = DeviceFingerprinter;
