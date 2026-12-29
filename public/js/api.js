const API_BASE = '/api/v1';

function esc(value) {
  return String(value ?? '-').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
  }[char]));
}

function formatApiError(err, fallbackMessage = 'Terjadi kesalahan pada layanan.') {
  if (!err) return fallbackMessage;
  const status = err.status ? `[${err.status}${err.error?.code ? ' ' + err.error.code : ''}] ` : '';
  const msg = err.error?.message || fallbackMessage;
  return status + msg;
}

async function api(method, path, body) {
  const token = sessionStorage.getItem('token');
  let res;

  try {
    res = await fetch(API_BASE + path, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(token ? { Authorization: 'Bearer ' + token } : {}),
      },
      body: body ? JSON.stringify(body) : undefined,
    });
  } catch (networkErr) {
    const err = {
      status: 503,
      error: {
        code: 'SERVICE_UNAVAILABLE',
        message: 'Tidak dapat terhubung ke server API.',
      },
    };
    if (typeof showFlash === 'function') {
      showFlash(formatApiError(err), 'error');
    }
    throw err;
  }

  const data = await res.json().catch(() => ({}));

  if (res.status === 401 && path !== '/session/login') {
    sessionStorage.removeItem('token');
    sessionStorage.removeItem('account');
    location.href = '/login';
    throw {
      status: 401,
      isUnauthorized: true,
      error: data.error || { code: 'UNAUTHORIZED', message: 'Sesi Anda telah berakhir. Silakan masuk kembali.' },
    };
  }

  if (!res.ok) {
    const normalizedError = data.error || {
      code: data.code || (res.status === 503 ? 'F1_UNAVAILABLE' : undefined),
      message: data.message || (res.status === 503
        ? 'Server F-1 sedang bangun atau tidak tersedia, coba lagi sekitar 1–2 menit.'
        : 'Permintaan gagal diproses.'),
      details: data.details || data.errors || null,
    };

    const errObj = {
      status: res.status,
      error: normalizedError,
    };

    if ([403, 502, 503, 504].includes(res.status) && path !== '/session/login' && typeof showFlash === 'function') {
      showFlash(formatApiError(errObj), 'error');
    }

    throw errObj;
  }

  return data;
}
