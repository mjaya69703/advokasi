# Sistem Advokasi - Complaint Management System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11-red" alt="Laravel 11">
  <img src="https://img.shields.io/badge/Filament-4.0-orange" alt="Filament 4.0">
  <img src="https://img.shields.io/badge/PHP-8.2-blue" alt="PHP 8.2">
  <img src="https://img.shields.io/badge/License-MIT-green" alt="MIT License">
</p>

## 📋 Tentang Sistem Advokasi

Sistem Advokasi adalah aplikasi manajemen pengaduan berbasis web yang dibangun menggunakan Laravel 11 dan Filament v4. Sistem ini dirancang untuk memudahkan pengelolaan keluhan dan saran dengan fitur-fitur modern dan user-friendly.

### ✨ Fitur Utama

- **Admin Panel Modern**: Interface admin yang elegant menggunakan Filament v4
- **Multi-Media Support**: Setiap aduan dapat memiliki multiple file media (gambar, dokumen)
- **Auto-Generated Codes**: Kode aduan otomatis dengan format ADU-YYYYMMDD-XXXX
- **Privacy Controls**: Opsi aduan anonim dan private
- **API Integration**: RESTful API untuk integrasi dengan sistem eksternal
- **Real-time Dashboard**: Dashboard dengan statistik dan performa handler
- **Status Tracking**: Pelacakan status aduan secara real-time
- **Soft Delete**: Data protection dengan soft delete

## 🚀 Tech Stack

- **Backend**: Laravel 11 (PHP 8.2)
- **Admin Panel**: Filament v4.0.12
- **Database**: SQLite/MySQL (configurable)
- **Icons**: Heroicons
- **Frontend**: Blade Templates + Livewire
- **Styling**: Tailwind CSS (via Filament)

## 📊 Database Schema

### Tabel Aduans
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| ditangani_oleh | bigint | ID user handler |
| code | string | Unique complaint code |
| nama_pelapor | string | Reporter name |
| nim_pelapor | string | Reporter ID/NIM |
| judul | string | Complaint title |
| keluhan | text | Complaint description |
| saran | text | Suggestions |
| tanggal_mulai | date | Start date |
| tanggal_selesai | date | End date |
| status | enum | baru/proses/selesai/ditolak/pending |
| metode_lapor | enum | Online/Offline/Telepon/Email |
| channel_lapor | enum | Website/Mobile/Call Center |
| is_anonim | boolean | Anonymous flag |
| is_private | boolean | Private flag |
| created_by/updated_by/deleted_by | bigint | Audit trail |

### Tabel Aduans Media
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| aduan_id | bigint | Foreign key to aduans |
| file_path | string | Media file path |
| file_name | string | Original filename |
| file_type | string | MIME type |
| file_size | bigint | File size in bytes |

## 🛠️ Installation & Setup

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite/MySQL

### Installation Steps

1. **Clone Repository**
```bash
git clone <repository-url>
cd advokasi
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Setup**
```bash
# For SQLite (default)
touch database/database.sqlite

# Run migrations
php artisan migrate
```

5. **Create Admin User**
```bash
php artisan make:filament-user
```

6. **Build Assets**
```bash
npm run build
```

7. **Start Development Server**
```bash
php artisan serve
```

## 🎯 Usage

### Admin Panel
Akses admin panel di: `http://localhost:8000/admin`

**Fitur Admin Panel:**
- Dashboard dengan statistik real-time
- Manajemen aduan lengkap dengan CRUD operations
- Upload multiple media per aduan
- Filter dan pencarian advanced
- Export data
- User management
- Performance analytics

### API Endpoints

#### Create Aduan
```bash
POST /api/aduan
Content-Type: application/json

{
    "keluhan": "Deskripsi keluhan",
    "saran": "Saran perbaikan",
    "nama_pelapor": "John Doe",
    "nim_pelapor": "2021110001",
    "judul": "Judul Aduan",
    "is_anonim": false,
    "is_private": false
}
```

#### Track Aduan
```bash
GET /api/aduan/track?code=ADU-20250914-0001
```

#### Get Status
```bash
GET /api/aduan/status?code=ADU-20250914-0001
```

### Response Format
```json
{
    "success": true,
    "message": "Aduan berhasil dibuat",
    "data": {
        "code": "ADU-20250914-0001",
        "status": "baru",
        "created_at": "2025-09-14T10:30:00Z"
    }
}
```

## 📱 Dashboard Widgets

### Statistics Overview
- Total Aduan
- Aduan Baru (menunggu ditangani)
- Sedang Diproses
- Aduan Selesai
- Aduan Bulan Ini

### Charts & Analytics
- **Distribusi Status**: Doughnut chart showing status distribution
- **Performa Handler**: Bar chart showing handler performance
- **Recent Aduans**: Table widget with latest complaints

### Key Metrics
- Response time tracking
- Resolution rate
- Handler workload distribution
- Monthly trends

## 🔧 Configuration

### File Upload
Konfigurasi upload file di `config/filesystems.php`:
```php
'aduan_media' => [
    'driver' => 'local',
    'root' => storage_path('app/public/aduan'),
    'url' => env('APP_URL').'/storage/aduan',
    'visibility' => 'public',
],
```

### Status Options
Status aduan yang tersedia:
- `baru`: Aduan baru masuk
- `proses`: Sedang ditangani
- `selesai`: Telah diselesaikan
- `ditolak`: Ditolak dengan alasan
- `pending`: Ditunda sementara

### Privacy Settings
- `is_anonim`: Menyembunyikan nama pelapor
- `is_private`: Membatasi akses data

## 🔒 Security Features

- **CSRF Protection**: Built-in Laravel CSRF protection
- **Input Validation**: Comprehensive request validation
- **File Upload Security**: Type and size validation
- **Privacy Controls**: Granular privacy settings
- **Audit Trail**: Complete activity logging
- **Soft Delete**: Data protection and recovery

## 🚀 API Features

### Auto-Detection
- `metode_lapor` otomatis set ke "Online" untuk API
- `channel_lapor` otomatis set ke "Website" untuk API
- Code generation otomatis dengan format unik

### Validation Rules
- Keluhan: required, min 10 characters
- Nama pelapor: required (unless anonymous)
- NIM: optional, format validation
- File upload: max 2MB, specific types only

## 📈 Performance & Monitoring

### Database Optimization
- Indexed columns for faster queries
- Efficient relationships
- Query optimization for dashboard

### Caching Strategy
- Model caching for statistics
- File upload optimization
- Session management

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Guidelines
- Follow PSR-12 coding standards
- Write comprehensive tests
- Update documentation
- Use meaningful commit messages

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

Untuk bantuan dan pertanyaan:
- Create an issue di GitHub repository
- Contact: [your-email@domain.com]
- Documentation: [link-to-docs]

## 🎉 Acknowledgments

- **Laravel Team**: Framework yang powerful
- **Filament Team**: Admin panel yang elegant
- **Community**: Contributors dan feedback

---

**Built with ❤️ using Laravel 11 & Filament v4**
