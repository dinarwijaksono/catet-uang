# Dokumentasi API
Berikut adalah dokumentasi untuk API bagian period.

### `GET /api/period/get-by-id/{period-id}`
Mengambil period berdasarkan id

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "success": true,
    "data": {
        "period": {
            "id": "[id]",
            "period_date": 1234656,
            "period_name": "Desember 2025",
            "is_close": false,
            "created_at": "10:11, 1 Januari 2026",
            "updated_at": "10:11, 1 Januari 2026",
        }
    }
}
```

**Contoh Respon:** 
Status code: 400
```json
{
   "success": false,
   "errors": {
        "general": ["Period tidak ditemukan."],
    }
}
```




### `GET /api/period/get-all`
Mengambil semua period.

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "success": true,
    "data": {
        "period": [
            {
                "id": 1,
                "period_date": 1234656,
                "period_name": "Desember 2025",
                "is_close": false,
                "created_at": "10:11, 1 Januari 2026",
                "updated_at": "10:11, 1 Januari 2026",
            },
            {
                "id": 1,
                "period_date": 1234656,
                "period_name": "Desember 2025",
                "is_close": false,
                "created_at": "10:11, 1 Januari 2026",
                "updated_at": "10:11, 1 Januari 2026",
            }
        ]
    }
}
```
