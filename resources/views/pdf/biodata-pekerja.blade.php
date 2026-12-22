<!DOCTYPE html>
<html>
<head>
    <title>BIODATA - {{ $data->nama }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page {
            margin: 0px;
        }
        html, body {
            font-family: Helvetica, Arial, sans-serif;
            margin: 0px;
            padding: 0px;
            background-color: #ffffff;
            color: #1e2e2c;
            font-size: 9.5px;
            line-height: 1.25;
        }
        .page-wrapper {
            padding: 18px 22px 54px 22px;
            position: relative;
        }
        /* Header Section */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            border-bottom: 2px solid #0e4d45;
            position: relative;
            z-index: 2;
        }
        .brand-title {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 4px;
            color: #0e4d45;
            margin: 0;
        }
        .brand-subtitle {
            font-size: 8.5px;
            letter-spacing: 2.5px;
            color: #3f6d67;
            margin: 2px 0;
            text-transform: uppercase;
        }
        .brand-tagline {
            font-size: 6.5px;
            letter-spacing: 0.8px;
            color: #6b8e89;
            margin: 0;
            text-transform: uppercase;
        }
        .biodata-badge {
            text-align: left;
            padding-left: 16px;
            border-left: 1.5px solid #b9d0cc;
            vertical-align: middle;
        }
        .biodata-badge-title {
            font-size: 20px;
            font-weight: bold;
            color: #0e4d45;
            letter-spacing: 1px;
            line-height: 1.1;
            margin-bottom: 2px;
        }
        .biodata-badge-text {
            font-size: 10px;
            font-weight: bold;
            color: #3f6d67;
            text-transform: uppercase;
            line-height: 1.25;
        }

        /* Layout & Data Tables */
        .layout-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 9px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .info-table td {
            border: 1px solid #b9d0cc;
            padding: 4.5px 7px;
            color: #1e2e2c;
            font-size: 9px;
            vertical-align: middle;
            word-wrap: break-word;
        }
        .info-table td.section-header {
            background-color: #0e4d45;
            color: #ffffff;
            text-align: left;
            font-size: 13px;
            font-weight: bold;
            padding: 6px 10px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-color: #0e4d45;
        }
        .info-table td.sub-header {
            background-color: #0e4d45;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: bold;
            padding: 5px 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-color: #0e4d45;
        }
        .info-table td.salary-header {
            background-color: #0e4d45;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: bold;
            padding: 5px 6px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-color: #0e4d45;
        }
        .row-mint td {
            background-color: #eaf2f0;
        }
        .row-white td {
            background-color: #ffffff;
        }
        .label-bold {
            font-weight: bold;
            color: #0e4d45;
            text-transform: uppercase;
            font-size: 8.2px;
        }
        .val-text {
            font-weight: bold;
            color: #162321;
            font-size: 9.2px;
        }

        /* Photo Box */
        .photo-cell {
            background-color: #eaf2f0;
            padding: 0px !important;
            text-align: center;
            height: 204px;
            vertical-align: middle;
            overflow: hidden;
        }
        .photo-cell img {
            max-width: 100%;
            max-height: 204px;
            width: auto;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        /* Checkboxes - DejaVu Sans required for Unicode checkmark in DomPDF */
        .checkbox-box {
            display: inline-block;
            width: 13px;
            height: 13px;
            border: 1.3px solid #0e4d45;
            background-color: #ffffff;
            text-align: center;
            line-height: 11px;
            font-size: 10px;
            font-weight: bold;
            font-family: 'DejaVu Sans', sans-serif;
            color: #0e4d45;
            vertical-align: middle;
            margin-right: 3px;
        }

        /* Note list */
        .note-box {
            margin-top: 7px;
            color: #2c423f;
            font-size: 8.3px;
            line-height: 1.35;
            background-color: #f4f9f7;
            border: 1px solid #cde0dc;
            padding: 6px 8px;
        }
        .note-title {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 3px;
            font-size: 9px;
            color: #0e4d45;
        }
        .note-list {
            margin: 0;
            padding-left: 14px;
        }
        .note-list li {
            margin-bottom: 2px;
        }

        /* Footer Banner */
        .footer-banner {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #0e4d45;
            color: #ffffff;
            text-align: center;
            padding: 10px 16px;
        }
        .footer-banner-title {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 2px;
        }
        .footer-banner-sub {
            font-size: 7px;
            letter-spacing: 1px;
            color: #cde0dc;
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <!-- TOP HEADER: Color Logo + BIODATA: JOB -->
    @php
        $logoColorPath = public_path('images/logo/logo-arafaire.png');
        $logoColorBase64 = file_exists($logoColorPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoColorPath))
            : null;
    @endphp
    <table class="header-table">
        <tr>
            <td style="width: 62%; vertical-align: middle; padding-bottom: 8px;">
                @if($logoColorBase64)
                    <img src="{{ $logoColorBase64 }}" alt="Arafaire Employment Agency" style="height: 54px; width: auto; display: block;">
                @else
                    <div class="brand-title">ARAFAIRE</div>
                    <div class="brand-subtitle">&mdash; EMPLOYMENT AGENCY &mdash;</div>
                    <div class="brand-tagline">CONNECTING TALENT &nbsp;|&nbsp; BUILDING FUTURES &nbsp;|&nbsp; CREATING OPPORTUNITIES</div>
                @endif
            </td>
            <td class="biodata-badge" style="width: 38%; padding-bottom: 8px;">
                <div class="biodata-badge-title">BIODATA</div>
                <div class="biodata-badge-text">
                    {{ strtoupper($data->lowongan->posisi ?? 'APPLICATION FORM') }}
                </div>
                <div style="font-size: 8.5px; color: #5b7c77; margin-top: 2px; font-weight: bold;">
                    CODE: {{ $data->kode_pekerja }}
                </div>
            </td>
        </tr>
    </table>

    <!-- SECTION 1: PERSONAL PARTICULAR TABLE (LEFT) + PHOTOGRAPH (RIGHT) -->
    <table class="layout-table">
        <tr>
            <!-- Left Column: Main Personal Particulars -->
            <td style="width: 73%; vertical-align: top; padding-right: 8px;">
                <table class="info-table">
                    <tr>
                        <td colspan="2" class="section-header">
                            {{ $data->nama }}
                        </td>
                    </tr>
                    <tr class="row-mint">
                        <td style="width: 50%;">
                            <span class="label-bold">AGE:</span>
                            <span class="val-text">{{ $data->umur_hitung }} Years Old</span>
                        </td>
                        <td style="width: 50%;">
                            <span class="label-bold">D.O.B:</span>
                            <span class="val-text">{{ $data->tanggal_lahir ? \Carbon\Carbon::parse($data->tanggal_lahir)->format('d F Y') : '-' }}</span>
                        </td>
                    </tr>
                    <tr class="row-white">
                        <td>
                            <span class="label-bold">BIRTH PLACE:</span>
                            <span class="val-text">{{ $data->tempat_lahir ?: '-' }}</span>
                        </td>
                        <td>
                            <span class="label-bold">MARITAL STATUS:</span>
                            <span class="val-text">{{ $data->status_perkawinan ?: '-' }}</span>
                        </td>
                    </tr>
                    <tr class="row-mint">
                        <td>
                            <span class="label-bold">NATIONALITY:</span>
                            <span class="val-text">{{ $data->warganegara ?: 'Indonesia' }}</span>
                        </td>
                        <td>
                            <span class="label-bold">HEIGHT &amp; WEIGHT:</span>
                            <span class="val-text">{{ $data->tinggi_badan ?: '-' }} cm &amp; {{ $data->berat_badan ?: '-' }} kg</span>
                        </td>
                    </tr>
                    <tr class="row-white">
                        <td>
                            <span class="label-bold">RACE / ETHNICITY:</span>
                            <span class="val-text">{{ $data->suku ?: '-' }}</span>
                        </td>
                        <td>
                            <span class="label-bold">RELIGION:</span>
                            <span class="val-text">{{ $data->agama ?: '-' }}</span>
                        </td>
                    </tr>
                    <tr class="row-mint">
                        <td>
                            <span class="label-bold">LAST EDUCATION:</span>
                            <span class="val-text">{{ $data->pendidikan_terakhir ?: '-' }}</span>
                        </td>
                        <td>
                            <span class="label-bold">MEDICAL:</span>
                            <span class="checkbox-box" style="margin-left: 6px;">{!! $data->medical_check ? '&#10003;' : '&nbsp;' !!}</span>
                            <span class="val-text">{{ $data->medical_check ? 'FIT / PASSED' : 'PENDING' }}</span>
                        </td>
                    </tr>
                    <tr class="row-white">
                        <td>
                            <span class="label-bold">LAST JOB:</span>
                            <span class="val-text">{{ $data->kerja_terakhir ?: '-' }}</span>
                        </td>
                        <td>
                            <span class="label-bold">TEL. NO.:</span>
                            <span class="val-text">{{ $data->phone ?: '-' }}</span>
                        </td>
                    </tr>
                    <tr class="row-mint">
                        <td colspan="2">
                            <span class="label-bold">HOME ADDRESS (NEXT-OF-KIN):</span>
                            <span class="val-text">{{ $data->alamat ?: '-' }}</span>
                        </td>
                    </tr>
                </table>
            </td>

            <!-- Right Column: Photograph -->
            <td style="width: 27%; vertical-align: top;">
                <table class="info-table">
                    <tr>
                        <td class="sub-header" style="text-align: center;">
                            PHOTO
                        </td>
                    </tr>
                    <tr>
                        <td class="photo-cell">
                            @if($fotoBase64)
                                <img src="{{ $fotoBase64 }}" alt="Worker Photo">
                            @else
                                <div style="color: #4f6b67; font-weight: bold; font-size: 9.5px;">
                                    PHOTO<br>(Recent)
                                </div>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- SECTION 2: FAMILY & NEXT-OF-KIN PARTICULARS -->
    <table class="info-table" style="margin-bottom: 9px;">
        <tr>
            <td colspan="3" class="sub-header">
                PERSONAL &amp; FAMILY PARTICULARS
            </td>
        </tr>
        <tr class="row-mint">
            <td style="width: 32%;">
                <div class="label-bold">CHILDREN</div>
                <div style="margin-top: 3px;">
                    <strong>TOTAL:</strong> <span class="val-text">{{ $data->jumlah_anak !== null && $data->jumlah_anak !== '' ? $data->jumlah_anak : '-' }}</span><br>
                    <strong>BOYS' AGE:</strong> <span class="val-text">{{ $data->umur_anak_laki ?: '-' }}</span><br>
                    <strong>GIRLS' AGE:</strong> <span class="val-text">{{ $data->umur_anak_perempuan ?: '-' }}</span>
                </div>
            </td>
            <td style="width: 33%;">
                <div class="label-bold">SIBLINGS AGE</div>
                <div style="margin-top: 3px;">
                    <strong>BOYS:</strong> <span class="val-text">{{ $data->umur_saudara_laki ?: '-' }}</span> &nbsp;|&nbsp;
                    <strong>GIRLS:</strong> <span class="val-text">{{ $data->umur_saudara_perempuan ?: '-' }}</span><br>
                    <strong>POSITION IN FAMILY (CHILD NO.):</strong> <span class="val-text">{{ $data->anak_ke ?: '-' }}</span>
                </div>
            </td>
            <td style="width: 35%;">
                <div class="label-bold">FAMILY NAME &amp; AGE</div>
                <div style="margin-top: 3px;">
                    <strong>SPOUSE:</strong> <span class="val-text">{{ $data->nama_pasangan ?: '-' }}</span> ({{ $data->umur_pasangan ? $data->umur_pasangan.' YO' : '-' }})<br>
                    <strong>FATHER:</strong> <span class="val-text">{{ $data->nama_ayah ?: '-' }}</span> ({{ $data->umur_ayah ? $data->umur_ayah.' YO' : '-' }})<br>
                    <strong>MOTHER:</strong> <span class="val-text">{{ $data->nama_ibu ?: '-' }}</span> ({{ $data->umur_ibu ? $data->umur_ibu.' YO' : '-' }})
                </div>
            </td>
        </tr>
    </table>

    <!-- SECTION 3: AGENCY USE (PASSPORT) + LANGUAGE PROFICIENCY + COMPLEXION -->
    <table class="layout-table">
        <tr>
            <!-- Left: Agency Use / Passport & Complexion -->
            <td style="width: 50%; vertical-align: top; padding-right: 5px;">
                <table class="info-table">
                    <tr>
                        <td colspan="2" class="sub-header">
                            AGENCY USE (PASSPORT)
                        </td>
                    </tr>
                    <tr class="row-mint">
                        <td style="width: 50%;">
                            <div class="label-bold">PASSPORT NO.</div>
                            <div class="val-text">{{ $data->no_paspor ?: '-' }}</div>
                        </td>
                        <td style="width: 50%;">
                            <div class="label-bold">ISSUE DATE</div>
                            <div class="val-text">{{ $data->tgl_keluar_paspor ? \Carbon\Carbon::parse($data->tgl_keluar_paspor)->format('d M Y') : '-' }}</div>
                        </td>
                    </tr>
                    <tr class="row-white">
                        <td>
                            <div class="label-bold">ISSUED AT</div>
                            <div class="val-text">{{ $data->tempat_keluar_paspor ?: '-' }}</div>
                        </td>
                        <td>
                            <div class="label-bold">EXPIRY DATE</div>
                            <div class="val-text">{{ $data->tgl_expired_paspor ? \Carbon\Carbon::parse($data->tgl_expired_paspor)->format('d M Y') : '-' }}</div>
                        </td>
                    </tr>
                    <tr class="row-mint">
                        <td colspan="2">
                            <div class="label-bold" style="margin-bottom: 3px;">COMPLEXION:</div>
                            <span style="margin-right: 12px;">
                                <span class="checkbox-box">{!! $data->warna_kulit === 'Dark' ? '&#10003;' : '&nbsp;' !!}</span>
                                <strong>Dark</strong>
                            </span>
                            <span style="margin-right: 12px;">
                                <span class="checkbox-box">{!! $data->warna_kulit === 'Tanned' ? '&#10003;' : '&nbsp;' !!}</span>
                                <strong>Tanned</strong>
                            </span>
                            <span>
                                <span class="checkbox-box">{!! $data->warna_kulit === 'Fair' ? '&#10003;' : '&nbsp;' !!}</span>
                                <strong>Fair</strong>
                            </span>
                        </td>
                    </tr>
                    @php
                        $simList = is_array($data->sim) ? $data->sim : [];
                        $simOptions = ['SIM A', 'SIM B1', 'SIM B2', 'SIM C', 'SIM Internasional'];
                    @endphp
                    <tr class="row-white">
                        <td colspan="2">
                            <div class="label-bold" style="margin-bottom: 3px;">DRIVING LICENSE:</div>
                            @foreach($simOptions as $simOpt)
                                <span style="margin-right: 7px; white-space: nowrap;">
                                    <span class="checkbox-box">{!! in_array($simOpt, $simList) ? '&#10003;' : '&nbsp;' !!}</span>
                                    <strong>{{ $simOpt === 'SIM Internasional' ? "Int'l" : $simOpt }}</strong>
                                </span>
                            @endforeach
                        </td>
                    </tr>
                </table>
            </td>

            <!-- Right: Language Proficiency -->
            <td style="width: 50%; vertical-align: top; padding-left: 5px;">
                <table class="info-table">
                    <tr>
                        <td colspan="3" class="sub-header">
                            LANGUAGE PROFICIENCY
                        </td>
                    </tr>
                    <tr class="row-mint" style="text-align: center;">
                        <td style="text-align: left; width: 44%;"><span class="label-bold">LANGUAGE</span></td>
                        <td style="width: 28%;"><span class="label-bold">WRITTEN</span></td>
                        <td style="width: 28%;"><span class="label-bold">SPOKEN</span></td>
                    </tr>
                    <tr class="row-white" style="text-align: center;">
                        <td style="text-align: left;"><span class="label-bold">Indonesian</span></td>
                        <td><span class="val-text">{{ $data->bahasa_indonesia_tulis ?: 'GOOD' }}</span></td>
                        <td><span class="val-text">{{ $data->bahasa_indonesia_cakap ?: 'GOOD' }}</span></td>
                    </tr>
                    <tr class="row-mint" style="text-align: center;">
                        <td style="text-align: left;"><span class="label-bold">English</span></td>
                        <td><span class="val-text">{{ $data->bahasa_inggris_tulis ?: '-' }}</span></td>
                        <td><span class="val-text">{{ $data->bahasa_inggris_cakap ?: '-' }}</span></td>
                    </tr>
                    <tr class="row-white" style="text-align: center;">
                        <td style="text-align: left;"><span class="label-bold">Mandarin</span></td>
                        <td><span class="val-text">{{ $data->bahasa_mandarin_tulis ?: '-' }}</span></td>
                        <td><span class="val-text">{{ $data->bahasa_mandarin_cakap ?: '-' }}</span></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- SECTION 3B: WORK EXPERIENCE -->
    @php
        $pengalamanList = is_array($data->pengalaman_kerja) ? $data->pengalaman_kerja : [];
    @endphp
    <table class="info-table" style="margin-bottom: 9px;">
        <tr>
            <td colspan="4" class="sub-header">
                WORK EXPERIENCE
            </td>
        </tr>
        <tr class="row-mint" style="text-align: center;">
            <td style="width: 6%;"><span class="label-bold">NO.</span></td>
            <td style="width: 32%; text-align: left;"><span class="label-bold">COUNTRY / EMPLOYER</span></td>
            <td style="width: 24%;"><span class="label-bold">PERIOD</span></td>
            <td style="width: 38%; text-align: left;"><span class="label-bold">POSITION / DUTIES</span></td>
        </tr>
        @if(count($pengalamanList) > 0)
            @foreach($pengalamanList as $idx => $exp)
                <tr class="{{ $idx % 2 === 0 ? 'row-white' : 'row-mint' }}">
                    <td style="text-align: center;"><span class="val-text">{{ $idx + 1 }}</span></td>
                    <td><span class="val-text">{{ $exp['negara_tempat'] ?? $exp['negara'] ?? '-' }}</span></td>
                    <td style="text-align: center;"><span class="val-text">{{ $exp['periode'] ?? $exp['tahun'] ?? '-' }}</span></td>
                    <td><span class="val-text">{{ $exp['posisi_tugas'] ?? $exp['posisi'] ?? '-' }}</span></td>
                </tr>
            @endforeach
        @else
            <tr class="row-white">
                <td colspan="4" style="text-align: center; color: #5b7c77; font-style: italic;">
                    No work experience listed
                </td>
            </tr>
        @endif
    </table>

    <!-- SECTION 4: WORK PREFERENCE (LEFT) + EXPECTED SALARY, TOTAL DEDUCTION & NOTE (RIGHT) -->
    @php
        $legacyPrefMap = [
            'Cooking / Memasak' => 'Cooking',
            'Taking Care of Aged / Menjaga Orang Tua' => 'Taking Care of Aged',
            'General Housework / Kerja Rumah' => 'General Housework',
        ];
        $rawPrefs = is_array($data->work_preferences) ? $data->work_preferences : [];
        $prefs = array_values(array_unique(array_map(function ($p) use ($legacyPrefMap) {
            return $legacyPrefMap[$p] ?? $p;
        }, $rawPrefs)));

        try {
            $masterPrefs = \Illuminate\Support\Facades\Schema::hasTable('work_preferences')
                ? \App\Models\WorkPreference::orderedList()->pluck('name')->toArray()
                : [];
        } catch (\Throwable $e) {
            $masterPrefs = [];
        }

        if (empty($masterPrefs)) {
            $masterPrefs = [
                'Driver',
                'Cooking',
                'Taking Care of Aged',
                'General Housework',
                'Baby Sitter / Taking Care of Children',
                'Waiters',
            ];
        }

        $extraPrefs = array_diff($prefs, $masterPrefs);
    @endphp
    <table class="layout-table" style="margin-bottom: 0px;">
        <tr>
            <!-- Work Preference Box -->
            <td style="width: 48%; vertical-align: top; padding-right: 6px;">
                <table class="info-table">
                    <tr>
                        <td class="sub-header">
                            WORK PREFERENCE / SKILLS
                        </td>
                    </tr>
                    <tr class="row-mint">
                        <td style="padding: 7px 9px;">
                            @foreach($masterPrefs as $prefLabel)
                                <div style="margin-bottom: 4px;">
                                    <span class="checkbox-box">{!! in_array($prefLabel, $prefs) ? '&#10003;' : '&nbsp;' !!}</span>
                                    <span class="val-text" style="font-size: 9px;">{{ $prefLabel }}</span>
                                </div>
                            @endforeach
                            @foreach($extraPrefs as $ep)
                                <div style="margin-bottom: 4px;">
                                    <span class="checkbox-box">&#10003;</span>
                                    <span class="val-text" style="font-size: 9px;">{{ $ep }}</span>
                                </div>
                            @endforeach
                            @if(!empty($data->skills))
                                <div style="margin-top: 6px; padding-top: 5px; border-top: 1px dashed #9ab9b4;">
                                    <div class="label-bold" style="margin-bottom: 2px;">ADDITIONAL SKILLS:</div>
                                    <div class="val-text" style="font-size: 8.8px; line-height: 1.3; white-space: pre-line;">{{ $data->skills }}</div>
                                </div>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>

            <!-- Expected Salary, Total Deduction & Note -->
            <td style="width: 52%; vertical-align: top; padding-left: 4px;">
                <table class="info-table">
                    <tr>
                        <td class="salary-header" style="width: 50%;">EXPECTED SALARY</td>
                        <td class="salary-header" style="width: 50%;">TOTAL DEDUCTION</td>
                    </tr>
                    <tr class="row-mint">
                        <td style="padding: 7px 5px; text-align: center; font-size: 11px; font-weight: bold; color: #0e4d45; background-color: #eaf2f0;">
                            {{ $data->expected_salary ?: '$450 PER MONTH' }}
                        </td>
                        <td style="padding: 7px 5px; text-align: center; font-size: 11px; font-weight: bold; color: #0e4d45; background-color: #eaf2f0;">
                            {{ $data->total_deduction ?: '$1,200 PER ENTRY' }}
                        </td>
                    </tr>
                </table>

                <div class="note-box">
                    <div class="note-title">NOTE:</div>
                    @if(!empty($data->catatan_salary))
                        <div style="white-space: pre-line;">{{ $data->catatan_salary }}</div>
                    @else
                        <ul class="note-list">
                            <li>Deductions are applicable for Indonesian Helpers &amp; Workers only.</li>
                            <li>Deductions can be spread up to 12-24 months, as mutually agreed between Employer &amp; Employee.</li>
                            <li>A monthly receipt showing the salary paid and deductions are compulsory.</li>
                            <li>Receipt books are available for purchase only at $7 each.</li>
                        </ul>
                    @endif
                </div>
            </td>
        </tr>
    </table>
</div>

<div class="footer-banner">
    <div class="footer-banner-title">ARAFAIRE EMPLOYMENT AGENCY</div>
    <div class="footer-banner-sub">CONNECTING TALENT &nbsp;|&nbsp; BUILDING FUTURES &nbsp;|&nbsp; CREATING OPPORTUNITIES</div>
</div>
</body>
</html>
