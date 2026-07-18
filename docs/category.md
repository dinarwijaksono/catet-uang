# Dokumentasi API
Berikut adalah dokumentasi untuk API bagian kategori.

### `POST /api/category`
Membuat kategori baru.

**Contoh Request:**
http header
    "api-token": "<<<string-random>>>"
```json
{
    "name": "Makanan",
    "type": "spending"
}
```

**Contoh Respon:** 
Status code: 201 created
```json
{
    "success": true,
    "data": {
        "category": {
            "code": "[string-random]",
            "name": "Makanan",
            "type": "spending",
            "created_at": "16:29, 10 November 2026",
            "updated_at": "16:29, 10 November 2026"
        }
    }
}
```

Status code: 422
```json
{
    "success": false,
    "errors": {
        "name": [<<<pesan-error>>>],
        "type": [<<<pesan-error>>>]
    }
} 
```





### `GET /api/category/get-by-code/{code}`
Mengambil semua kategori berdasarkan code.

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "success": true,
    "data": {
        "category": {
            "code": "[string-random]",
            "name": "Makanan",
            "type": "spending",
            "created_at": "10:11, 1 Januari 2026",
            "updated_at": "10:11, 1 Januari 2026",
        }
    }    
}
```

Status code: 400 Ok
```json
{
    "success": false,
    "message": "Kategori tidak ditemukan."
}
```





### `GET /api/category/get-by-type/{type}`
Mengambil semua kategori berdasarkan type (income/spending).

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "success": true,
    "data": {
        "category": {
            [
                {
                    "code": "[string-random]",
                    "name": "Makanan",
                    "type": "spending",
                    "created_at": "10:11, 1 Januari 2026",
                    "updated_at": "10:11, 1 Januari 2026",
                },
                {
                    "code": "[string-random]",
                    "name": "Makanan",
                    "type": "spending",
                    "created_at": "10:11, 1 Januari 2026",
                    "updated_at": "10:11, 1 Januari 2026",
                }
            ]
        },
        "category_count": 2
    }
}
```







### `GET /api/category/get-all`
Mengambil semua kategori.

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "success": true,
    "data": {
        "category": {
            [
                {
                    "code": "[string-random]",
                    "name": "Makanan",
                    "type": "spending",
                    "created_at": "10:11, 1 Januari 2026",
                    "updated_at": "10:11, 1 Januari 2026",
                },
                {
                    "code": "[string-random]",
                    "name": "Makanan",
                    "type": "spending",
                    "created_at": "10:11, 1 Januari 2026",
                    "updated_at": "10:11, 1 Januari 2026",
                }
            ]
        },
        "category_count": 2
    }
}
```




### `DELETE /api/category/{code}`
Menghapus kategori berdasarkan kodenya

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 204 No Content

Status code: 400 Bad Request
- Jika kode kategori masih digunakan untuk transaksi
```json
{
    "Message": "Tidak bisa menghapus kategori yang masih digunakan."
} 
```

Status code: 401 Unauthorized
```json
{
    "Message": "Token tidak valid."
} 
```

Status code: 422 Bad Request
- jika code kategori yang dikirim tidak ada di database
```json
{
    "Message": "Kategori tidak ditemukan."
} 
```