# Dokumentasi API
Berikut adalah dokumentasi untuk API bagian transaksi.

### `POST /api/transaction`
Membuat 1 transaksi baru.

**Contoh Request:**
http header
    "api-token": "[string-random]"
```json
{
    "date": "2025-12-01",
    "category": "[code-category]",
    "type": "spending",
    "value": 10000,
    "description": "Makanan",
}
```

**Contoh Respon:** 
Status code: 201 created 
```json
{
    "success": true,
    "data": {
        "period": {
            "id": 12,
            "period_date": 123456,
            "period_name": "Desember 2025",
            "is_close": false,
            "created_at": "10:11, 01-01-2025",
            "updated_at": "10:11, 01-01-2025",
        },
        "category": {
            "code": "[string-random]",
            "name": "dikasih",
            "type": "income",
            "created_at": "10:11, 01-01-2025",
            "updated_at": "10:11, 01-01-2025",
        },
        "transaction": {
            "code": "[string-random]",
            "date": "1 Desember 2025",
            "income": 10000,
            "spending": 0,
            "description": "dikasih",
            "created_at": "10:11, 01-01-2025",
            "updated_at": "10:11, 01-01-2025",
        }
    }
}
```

Status code: 401 Unauthorized
```json
{
    "Message": "Token tidak valid."
} 
```

Status code: 422 Unprocesssable Content
- jika validasi tidak terpenuhi
```json
{
    "errors": {
        "type": ["_message_"],
        "value": ["_message_"],
        }
} 
```





### `POST /api/transaction/create-from-text`
Membuat 1 atau banyak transaksi baru dari text.

**Contoh Request:**
http header
    "api-token": "[string-random]"
```json
{
    "text": "
    dd/mm/yyyy | Spending | makanan | makan siang | 15000,
    dd/mm/yyyy | Spending | makanan | makan malam | 20000,
    "
}
```

**Contoh Respon:** 
Status code: 201 created
```json
{
    "message": "Transaksi berhasil disimpan."
}
```

Status code: 400 Bad Request
```json
{
    "Message": "Transaksi gagal disimpan, format text salah."
} 
```


Status code: 401 Unauthorized
```json
{
    "Message": "Token tidak valid."
} 
```

Status code: 422 Unprocesssable Content
- jika kode transaksi yang dikirim tidak ada di database
```json
{
    "Message": "Transaksi gagal disimpan, text kosong."
} 
```





### `GET /api/transaction/get-by-code/{code}`
Mengambil 1 transaksi berdasarkan kodenya.

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 201 created 
```json
{
    "success": true,
    "data": {
        "period": {
            "id": 12,
            "period_date": 123456,
            "period_name": "Desember 2025",
            "is_close": false,
            "created_at": "10:11, 01-01-2025",
            "updated_at": "10:11, 01-01-2025",
        },
        "category": {
            "code": "[string-random]",
            "name": "dikasih",
            "type": "income",
            "created_at": "10:11, 01-01-2025",
            "updated_at": "10:11, 01-01-2025",
        },
        "transaction": {
            "code": "[string-random]",
            "date": "1 Desember 2025",
            "income": 10000,
            "spending": 0,
            "description": "dikasih",
            "created_at": "10:11, 01-01-2025",
            "updated_at": "10:11, 01-01-2025",
        }
    }
}
```

Status code: 400
- jika kode transaksi yang dikirim tidak ada di database
```json
{
    "success": false,
    "Message": "Transaksi tidak ditemukan."
} 
```

Status code: 401 Unauthorized
```json
{
    "success": false,
    "Message": "Token tidak valid."
} 
```





### `GET /api/transaction/get-by-date/{2025-10-20}`
Mengambil transaksi berdasarkan tanggal.

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "data": {
        [
            {
            "period": {
                "id": 12,
                "period_date": 123456,
                "period_name": "Desember 2025",
                "is_close": false,
                "created_at": "10:11, 01-01-2025",
                "updated_at": "10:11, 01-01-2025",
            },
            "category": {
                "code": "[string-random]",
                "name": "dikasih",
                "type": "income",
                "created_at": "10:11, 01-01-2025",
                "updated_at": "10:11, 01-01-2025",
            },
            "transaction": {
                "code": "[string-random]",
                "date": "1 Desember 2025",
                "income": 10000,
                "spending": 0,
                "description": "dikasih",
                "created_at": "10:11, 01-01-2025",
                "updated_at": "10:11, 01-01-2025",
            }
            }
        ],
        [
            {
            "period": {
                "id": 12,
                "period_date": 123456,
                "period_name": "Desember 2025",
                "is_close": false,
                "created_at": "10:11, 01-01-2025",
                "updated_at": "10:11, 01-01-2025",
            },
            "category": {
                "code": "[string-random]",
                "name": "dikasih",
                "type": "income",
                "created_at": "10:11, 01-01-2025",
                "updated_at": "10:11, 01-01-2025",
            },
            "transaction": {
                "code": "[string-random]",
                "date": "1 Desember 2025",
                "income": 10000,
                "spending": 0,
                "description": "dikasih",
                "created_at": "10:11, 01-01-2025",
                "updated_at": "10:11, 01-01-2025",
            }
            }
        ]
    },
    "transaction_count": 2
}
```

Status code: 400
- Jika user mengirim bukan tanggal / format tanggal tidak valid.
```json
{
    "Message": "Permintaan tidak valid."
} 
```

Status code: 401 Unauthorized
```json
{
    "Message": "Token tidak valid."
} 
```




### `GET /api/transaction/get-by-category/{categoryCode}`
Mengambil semua transaksi berdasarkan kategori tetapi di paging 50 transaksi.

**Contoh Request:**
http header
    "api-token": "[string-random]"


**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "success": true,
    "data": {
        "transaction_list": {
            {
                "period": {
                    "id": 12,
                    "period_date": 123456,
                    "period_name": "Desember 2025",
                    "is_close": false,
                    "created_at": "10:11, 01-01-2025",
                    "updated_at": "10:11, 01-01-2025",
                },
                "category": {
                    "code": "[string-random]",
                    "name": "dikasih",
                    "type": "income",
                    "created_at": "10:11, 01-01-2025",
                    "updated_at": "10:11, 01-01-2025",
                },
                "transaction": {
                    "code": "[string-random]",
                    "date": "1 Desember 2025",
                    "income": 10000,
                    "spending": 0,
                    "description": "dikasih",
                    "created_at": "10:11, 01-01-2025",
                    "updated_at": "10:11, 01-01-2025",
                }
            }
        },
        "current_page": 1,
        "total_page": 10
    }

}
```

Status code: 400
- Jika user mengirim kategori yang tidak valid
```json
{
    "success": false,
    "errors": {
        "general": ["Transaksi tidak ditemukan."]
    }
} 
```







### `GET /api/transaction/get-all-paging/{page}`
Mengambil semua transaksi tetapi di paging 50 transaksi.

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "success": true,
    "data": {
        "transaction_list": {
            {
                "period": {
                    "id": 12,
                    "period_date": 123456,
                    "period_name": "Desember 2025",
                    "is_close": false,
                    "created_at": "10:11, 01-01-2025",
                    "updated_at": "10:11, 01-01-2025",
                },
                "category": {
                    "code": "[string-random]",
                    "name": "dikasih",
                    "type": "income",
                    "created_at": "10:11, 01-01-2025",
                    "updated_at": "10:11, 01-01-2025",
                },
                "transaction": {
                    "code": "[string-random]",
                    "date": "1 Desember 2025",
                    "income": 10000,
                    "spending": 0,
                    "description": "dikasih",
                    "created_at": "10:11, 01-01-2025",
                    "updated_at": "10:11, 01-01-2025",
                }
            }
        },
        "current_page": 1,
        "total_page": 10
    }

}
```





### `GET /api/transaction/summary-each-date/{page}`
Mengambil rincian transaksi tetapi di paging 30 transaksi

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "success": true,
    "data": {
        "summary": {
            [
                "date": "2026-01-27",
                "total_income": 1000,
                "total_spending": 5000
            ],
            [
                "date": "2026-01-26",
                "total_income": 1000,
                "total_spending": 5000
            ],
            [
                "date": "2026-01-25",
                "total_income": 1000,
                "total_spending": 5000
            ]
        },
        "current_page": 1,
        "total_page": 10
    }    
}
```




### `GET /api/transaction/get-by-period/{period-id}`
Mengambil semua transaksi berdasarkan period.

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "summary": true,
    "data": {
        "transaction_list": {
            [
            "period": {
                "id": 12,
                "period_date": 123456,
                "period_name": "Desember 2025",
                "is_close": false,
                "created_at": "10:11, 01-01-2025",
                "updated_at": "10:11, 01-01-2025",
            },
            "transaksi": {
                "code": "[string-random]",
                "date": "1 Desember 2025",
                "income": 10000,
                "spending": 0,
                "description": "dikasih",
                "created_at": "10:11, 01-01-2025",
                "updated_at": "10:11, 01-01-2025",
            },
            "category": {
                "code": "[string-random]",
                "name": "dikasih",
                "type": "income",
                "created_at": "10:11, 01-01-2025",
                "updated_at": "10:11, 01-01-2025",
            }
            ]
        }
    }
}
```





### `PUT /api/transaction/{code}`
update transaksi berdasarkan kodenya.

**Contoh Request:**
http header
    "api-token": "[string-random]"
```json
{
    "date": "2025-12-01",
    "category": "[code-category]",
    "type": "spending",
    "value": 10000,
    "description": "Makanan",
}
```

**Contoh Respon:** 
Status code: 200 Ok
```json
{
    "data": {
        "period": {
            "id": 12,
            "period_date": 123456,
            "period_name": "Desember 2025",
            "is_close": false,
            "created_at": "10:11, 01-01-2025",
            "updated_at": "10:11, 01-01-2025",
        },
        "category": {
            "code": "[string-random]",
            "name": "dikasih",
            "type": "income",
            "created_at": "10:11, 01-01-2025",
            "updated_at": "10:11, 01-01-2025",
        },
        "code": "[string-random]",
        "date": "1 Desember 2025",
        "income": 10000,
        "spending": 0,
        "description": "dikasih",
        "created_at": "10:11, 01-01-2025",
        "updated_at": "10:11, 01-01-2025",
    }
}
```

Status code: 401 Unauthorized
```json
{
    "Message": "Token tidak valid."
} 
```

Status code: 422 Unprocesssable Content
- jika validasi tidak terpenuhi
```json
{
    "errors": {
        "type": ["_message_"],
        "value": ["_message_"],
        }
} 
```



### `Delete /api/transaction/{code}`
Menghapus transaksi berdasarkan kodenya.

**Contoh Request:**
http header
    "api-token": "[string-random]"

**Contoh Respon:** 
Status code: 204 No Content
