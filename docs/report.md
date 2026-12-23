# Dokumentasi API
Berikut adalah dokumentasi untuk API bagian report.

### `GET /api/report/total-income-spending`
Mengembil total pemasukan (total_income) dan total pengeluaran (total_spending).

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 success 
```json
{
    "success": true,
    "data": {
        "total_income": 10000,
		"total_spending": 1000,
        "difference": 0
    }
}
```



### `GET /api/report/total-income-spending-every-period`
Mengembil total pemasukan (total_income) dan total pengeluaran (total_spending) perbulan (period).

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 success 
```json
{
    "success": true,
    "data": {[
        {
            "period": {
                "id": 1234,
                "period_date": 12345,
                "period_name": "januari 2026",
                "is_close": false,
                "created_at": "10:11, 01-10-2025",
                "updated_at": "10:11, 01-10-2025",
            },            
            "total_income": 1234,
            "total_spending": 1234,
            "difference": 1234            
        }, 
        {
            "period": {
                "id": 1234,
                "period_date": 12345,
                "period_name": "januari 2026",
                "is_close": false,
                "created_at": "10:11, 01-10-2025",
                "updated_at": "10:11, 01-10-2025",
            },            
            "total_income": 1234,
            "total_spending": 1234,
            "difference": 1234            
        }, 
    ]}
}
```



### `POST /api/report/get-csv-total-income-spending-every-period`
Mendownload file csv berisi rincian total pemasukan dan pengeluaran setiap periode

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 Ok
```
[
    "Content-Type": "text/csv"
]
```

Status code: 401 Unauthorized
```json
{
    "success": false,
    "message": "Token tidak valid."
} 
```



### `GET /api/report/summary-each-category-by-period/{periodId}`
Mengembil ringkasan setiap kategori berdasarkan period

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 success 
```json
{
    "success": true,
    "data": {[
        {
            "period": {
                "id": 1234,
                "period_date": 12345,
                "period_name": "januari 2026",
                "is_close": false,
                "created_at": "10:11, 01-10-2025",
                "updated_at": "10:11, 01-10-2025",
            },
            "summary": {
                [
                    "category": {
                        "code": "[string-random]",
                        "name": "Makanan",
                        "type": "spending",
                        "created_at": "10:11, 1 Januari 2026",
                        "updated_at": "10:11, 1 Januari 2026",
                    },
                    "total_income": 10000,
                    "total_spending": 0
                ],
                [
                    "category": {
                        "code": "[string-random]",
                        "name": "Makanan",
                        "type": "spending",
                        "created_at": "10:11, 1 Januari 2026",
                        "updated_at": "10:11, 1 Januari 2026",
                    },
                    "total_income": 10000,
                    "total_spending": 0
                ]
            }
        }
    ]}
}
```

Status code: 400
```json
{
    "success": false,
    "errors": {
        "general": ["Data tidak ditemukan."]
    }
}
```