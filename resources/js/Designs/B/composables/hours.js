// Opening-hours helpers for venue pages (Restaurant, Tennis Restaurant, Menu of the Day).
// Hours come from Admin → Settings as text, e.g. "07:00 – 23:00".
import { onMounted, onUnmounted, ref } from 'vue';

// Skopje time in minutes, set after mount and refreshed every 30 s (null before that, so
// server-free first paint and hydration never depend on the visitor's clock)
export function useSkopjeClock() {
    const minutes = ref(null);
    let timer = null;
    onMounted(() => {
        minutes.value = skopjeMinutes();
        timer = setInterval(() => { minutes.value = skopjeMinutes(); }, 30000);
    });
    onUnmounted(() => clearInterval(timer));
    return minutes;
}

// "07:00 – 23:00" → { from: 420, to: 1380 } (minutes since midnight), or null
export function parseRange(text) {
    const m = String(text || '').match(/(\d{1,2})[:.h](\d{2})\s*[–—-]\s*(\d{1,2})[:.h](\d{2})/);
    if (!m) return null;
    const from = Number(m[1]) * 60 + Number(m[2]);
    const to = Number(m[3]) * 60 + Number(m[4]);
    return { from, to: to === 0 ? 1440 : to };
}

// "23:00" → 1380, or null
export function parseTime(text) {
    const m = String(text || '').match(/(\d{1,2})[:.h](\d{2})/);
    return m ? Number(m[1]) * 60 + Number(m[2]) : null;
}

// Minutes since midnight, Skopje time (null if Intl can't do time zones)
export function skopjeMinutes(date = new Date()) {
    try {
        const parts = new Intl.DateTimeFormat('en-GB', { timeZone: 'Europe/Skopje', hour: '2-digit', minute: '2-digit', hour12: false }).formatToParts(date);
        const get = (type) => Number(parts.find((p) => p.type === type)?.value);
        return (get('hour') % 24) * 60 + get('minute');
    } catch {
        return null;
    }
}

// Is `minutes` inside the range (overnight ranges like 22:00 – 02:00 included)?
export function isOpen(range, minutes) {
    if (!range || minutes === null || minutes === undefined) return null;
    return range.from <= range.to
        ? minutes >= range.from && minutes < range.to
        : minutes >= range.from || minutes < range.to;
}

export const fmtMinutes = (minutes) => `${String(Math.floor(minutes / 60) % 24).padStart(2, '0')}:${String(minutes % 60).padStart(2, '0')}`;
