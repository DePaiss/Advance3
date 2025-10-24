<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Obat - {{ $medicalRecord->patient->nama }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background: white;
        }
        
        .prescription-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: white;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .clinic-name {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
        }
        
        .clinic-address {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        
        .prescription-title {
            font-size: 20px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 20px;
        }
        
        .patient-info {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #2563eb;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            width: 120px;
            color: #374151;
        }
        
        .info-value {
            color: #1f2937;
        }
        
        .prescription-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .prescription-table th {
            background: #2563eb;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        
        .prescription-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .prescription-table tr:nth-child(even) {
            background: #f9fafb;
        }
        
        .prescription-table tr:hover {
            background: #f3f4f6;
        }
        
        .dosage {
            background: #dbeafe;
            color: #1e40af;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        
        .instructions {
            background: #f0f9ff;
            color: #0369a1;
            padding: 4px 8px;
            border-radius: 4px;
            font-style: italic;
        }
        
        .doctor-signature {
            margin-top: 40px;
            text-align: right;
        }
        
        .signature-line {
            border-bottom: 1px solid #333;
            width: 200px;
            margin: 20px 0 5px auto;
        }
        
        .doctor-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .doctor-license {
            font-size: 12px;
            color: #666;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
        
        .print-date {
            text-align: right;
            margin-bottom: 20px;
            font-size: 14px;
            color: #666;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .prescription-container {
                margin: 0;
                padding: 0;
                max-width: none;
            }
            
            .no-print {
                display: none !important;
            }
            
            .prescription-table {
                page-break-inside: avoid;
            }
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .print-button:hover {
            background: #1d4ed8;
        }
        
        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: #6b7280;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        
        .back-button:hover {
            background: #4b5563;
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="print-button no-print">
        🖨️ Cetak Resep
    </button>
    
    <a href="{{ route('medical-records.show', $medicalRecord) }}" class="back-button no-print">
        ← Kembali
    </a>
    
    <div class="prescription-container">
        <div class="print-date">
            Dicetak pada: {{ now()->format('d F Y H:i') }}
        </div>
        
        <div class="header">
            <div class="clinic-name">KLINIK SEHAT MANDIRI</div>
            <div class="clinic-address">
                Jl. Kesehatan No. 123, Jakarta Selatan<br>
                Telp: (021) 1234-5678 | Email: info@kliniksehat.com
            </div>
        </div>
        
        <div class="prescription-title">RESEP OBAT</div>
        
        <div class="patient-info">
            <div class="info-row">
                <div class="info-label">Nama Pasien:</div>
                <div class="info-value">{{ $medicalRecord->patient->nama }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">NIK:</div>
                <div class="info-value">{{ $medicalRecord->patient->nik }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Periksa:</div>
                <div class="info-value">{{ $medicalRecord->tanggal_periksa->format('d F Y H:i') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Dokter:</div>
                <div class="info-value">{{ $medicalRecord->doctor->nama }} ({{ $medicalRecord->doctor->spesialisasi }})</div>
            </div>
        </div>
        
        @if($medicalRecord->prescriptions && $medicalRecord->prescriptions->count() > 0)
        <table class="prescription-table">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 30%">Nama Obat</th>
                    <th style="width: 15%">Dosis</th>
                    <th style="width: 25%">Aturan Pakai</th>
                    <th style="width: 10%">Jumlah</th>
                    <th style="width: 15%">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($medicalRecord->prescriptions as $index => $prescription)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: bold;">{{ $prescription->nama_obat }}</td>
                    <td><span class="dosage">{{ $prescription->dosis }}</span></td>
                    <td><span class="instructions">{{ $prescription->aturan_pakai }}</span></td>
                    <td>{{ $prescription->jumlah }}</td>
                    <td>Rp {{ number_format($prescription->harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div style="margin-top: 20px; text-align: right; font-weight: bold; font-size: 16px;">
            Total Biaya: Rp {{ number_format($medicalRecord->prescriptions->sum(function($p) { return $p->jumlah * $p->harga; }), 0, ',', '.') }}
        </div>
        
        @else
        <div style="text-align: center; padding: 40px; color: #666; font-style: italic;">
            Tidak ada resep obat untuk rekam medis ini
        </div>
        @endif
        
        <div class="doctor-signature">
            <div class="signature-line"></div>
            <div class="doctor-name">{{ $medicalRecord->doctor->nama }}</div>
            <div class="doctor-license">SIP: {{ $medicalRecord->doctor->no_izin }}</div>
        </div>
        
        <div class="footer">
            <p>Resep ini berlaku untuk 1 (satu) kali pembelian obat</p>
            <p>Terima kasih atas kepercayaan Anda kepada Klinik Sehat Mandiri</p>
        </div>
    </div>
    
    <script>
        // Auto print when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>
