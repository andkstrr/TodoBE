<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## API Documentation / Dokumentasi API

Base URL: `http://localhost:8000/api`

### 1. Tasks (Tugas)

Manage your daily tasks. / *Kelola tugas harian Anda.*

#### Get All Tasks / Ambil Semua Tugas
Get a list of all tasks. / *Dapatkan daftar semua tugas.*

- **URL**: `/api/tasks`
- **Method**: `GET`
- **Response**:
```json
{
    "message": "List of tasks",
    "data": [
        {
            "id": 1,
            "title": "Belajar Laravel",
            "description": "Mempelajari fitur dasar Laravel",
            "status": "pending",
            "priority": "high",
            "due_date": "2023-12-31",
            "assigned_to": "Andi",
            "created_at": "2023-10-27T00:00:00.000000Z",
            "updated_at": "2023-10-27T00:00:00.000000Z"
        }
    ]
}
```

#### Create Task / Buat Tugas Baru
Create a new task. / *Buat tugas baru.*

- **URL**: `/api/tasks`
- **Method**: `POST`
- **Body Parameters**:
    - `title` (required, string): Task title / *Judul tugas*.
    - `description` (nullable, string): Task description / *Deskripsi tugas*.
    - `status` (in: pending, in_progress, done): Task status / *Status tugas*.
    - `priority` (in: low, medium, high): Task priority / *Prioritas tugas*.
    - `due_date` (nullable, date): Due date (YYYY-MM-DD) / *Tenggat waktu*.
    - `assigned_to` (required, string): Person assigned / *Orang yang ditugaskan*.

- **Response**:
```json
{
    "message": "Task created successfully",
    "data": {
        "title": "Mengerjakan Project",
        "description": "Menyelesaikan fitur API",
        "status": "in_progress",
        "priority": "high",
        "due_date": "2023-11-01",
        "assigned_to": "Budi",
        "updated_at": "2023-10-27T01:00:00.000000Z",
        "created_at": "2023-10-27T01:00:00.000000Z",
        "id": 2
    }
}
```

#### Get Task Detail / Ambil Detail Tugas
Get details of a specific task. / *Dapatkan detail tugas tertentu.*

- **URL**: `/api/tasks/{id}`
- **Method**: `GET`
- **Response**:
```json
{
    "message": "Task detail",
    "data": {
        "id": 1,
        "title": "Belajar Laravel",
        ...
    }
}
```

#### Update Task / Perbarui Tugas
Update an existing task. / *Perbarui tugas yang ada.*

- **URL**: `/api/tasks/{id}`
- **Method**: `PUT`
- **Body Parameters**: (Same as Create Task, but optional / *Sama seperti Buat Tugas, tapi opsional*)
- **Response**:
```json
{
    "message": "Task updated successfully",
    "data": { ... }
}
```

#### Delete Task / Hapus Tugas
Delete a task permanently. / *Hapus tugas secara permanen.*

- **URL**: `/api/tasks/{id}`
- **Method**: `DELETE`
- **Response**:
```json
{
    "message": "Task deleted successfully",
    "data": true
}
```

#### Filter Tasks / Filter Tugas
Filter tasks by multiple criteria. / *Filter tugas berdasarkan beberapa kriteria.*

- **URL**: `/api/tasks/filters`
- **Method**: `GET`
- **Query Parameters**:
    - `status`: pending, in_progress, done
    - `priority`: low, medium, high
    - `due_date`: YYYY-MM-DD
    - `due_date_sort`: asc, desc
    - `search`: Search by title or description / *Cari berdasarkan judul atau deskripsi*

- **Example**: `/api/tasks/filters?status=pending&priority=high`
- **Response**:
```json
{
    "message": "Filtered tasks",
    "data": [ ... ]
}
```

#### Count Tasks / Hitung Tugas
Count tasks grouped by status. / *Hitung tugas dikelompokkan berdasarkan status.*

- **URL**: `/api/tasks/count`
- **Method**: `GET`
- **Response**:
```json
{
    "message": "Task counts by status",
    "data": {
        "pending": 5,
        "in_progress": 2,
        "done": 10
    }
}
```
