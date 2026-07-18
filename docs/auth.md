# Dokumentasi API
Berikut adalah dokumentasi untuk API bagian Autentikasi.

### `POST /api/register`
Mendaftarkan pengguna baru.

**Contoh Request:**
```json
{
    "name": "John Doe",
    "email": "budi@gmail.com",
    "password": "password",
    "confirmation_password": "password"
}
```

Status code: 201 Created
**Contoh Response:**
```json
{
    "success": true,
    "data": {
        "user": {
            "name": "John Doe",
            "email": "budi@gmail.com",
            "created_at": "10:11, 01-10-2025",
            "updated_at": "10:11, 01-10-2025",
        }
    }    
}
```

Status code: 422
**Contoh Response:**
```json
{
    "success": false,
    "errors": {
        "name": ["<pesan-error>"],
        "email": ["<pesan-error>"]
    }
}
```




### `POST /api/login`
Login.

**Contoh Request:**
```json
{
    "email": "budi@gmail.com",
    "password": "password",
}
```

Status code: 200 Success
**Contoh Response:**
```json
{
    "data": {
        "user": {
            "name": "John Doe",
            "email": "budi@gmail.com",
            "created_at": "10:11, 01-10-2025",
            "updated_at": "10:11, 01-10-2025",
        },        
        "token": {
            "api_token": "[string-random]",
            "expired_token": "10:11, 01-10-2025",
            "created_at": "10:11, 01-10-2025",
            "updated_at": "10:11, 01-10-2025",
        }
    }
}
```

Status code: 400
**Contoh Response:**
```json
{
    "success": false,
    "errors": {
        "general": ["<Email atau password salah.>"],
    }
}
```

Status code: 422
**Contoh Response:**
```json
{
    "success": false,
    "errors": {
        "name": ["<pesan-error>"],
        "email": ["<pesan-error>"]
    }
}
```






### `GET /api/user`
Mengambil informasi user berdasarkan api-token.

**Contoh Request:**
http header
    "api-token": "[string-random]"


Status code: 200
**Contoh Respon:**
```json
{
    "data": {
        "user": {
            "name": "John Doe",
            "email": "budi@gmail.com",
            "created_at": "2026-06-09 21:32:51",
            "updated_at": "2026-06-09 21:32:51",
        }
    }
} 
```

Status code: 401 Unauthorized
```json
{
    "success": false,
    "Message": "Token tidak valid."
} 
```


### `DELETE /api/logout`
Logout, dan menghapus api-token.

**Contoh Request:**
http header
    "api-token": "[string-random]"


**Contoh Respon:**
Status code: 204 No Content
