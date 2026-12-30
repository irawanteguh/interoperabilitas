-- Master LOINC SATUSEHAT: 354 kode dari laporan 30 Desember 2026.
-- Hanya persiapan; belum dieksekusi oleh agen. Jalankan sebagai script Oracle.
-- Encoding file UTF-8; gunakan client dengan charset UTF-8.
-- Sumber dan lisensi: README.md, lima XLSX asli; https://loinc.org/license
-- Tidak mengubah baris existing. Tanpa COMMIT otomatis.
-- LOCK EXCLUSIVE NOWAIT diperlukan karena trigger RS_ID memakai COUNT(*)+1.
-- Jika gagal, perubahan blok ini di-rollback ke savepoint; transaksi sebelumnya tidak disentuh.
SET DEFINE OFF
SET SERVEROUTPUT ON

DECLARE
    v_inserted PLS_INTEGER := 0;
    v_skipped PLS_INTEGER := 0;
    v_count PLS_INTEGER;
    v_collision PLS_INTEGER;
    v_next_id VARCHAR2(15);
    v_trigger_count PLS_INTEGER;
BEGIN
    SAVEPOINT before_loinc_354;
    LOCK TABLE SR01_SATUSEHAT_LOINC IN EXCLUSIVE MODE NOWAIT;
    SELECT COUNT(*) INTO v_trigger_count
    FROM USER_TRIGGERS
    WHERE TRIGGER_NAME = 'SR01_SATUSEHAT_LOINC_BIR' AND STATUS = 'ENABLED';
    IF v_trigger_count <> 1 THEN
        RAISE_APPLICATION_ERROR(-20001, 'Trigger pembentuk RS_ID harus aktif.');
    END IF;

    -- LOINC 12-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '12-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '12-5', 'Amikacin [Susceptibility] by Minimum inhibitory concentration (MIC)', 'http://loinc.org', 'Mikrobiologi', 'Amikacin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Minimum Inhibitory Concentration (MIC)', 'Amikacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'MIC', NULL, '1.0', '1.0', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 13-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '13-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '13-3', 'Amikacin [Susceptibility] by Disk diffusion (KB)', 'http://loinc.org', 'Mikrobiologi Klinik', 'Amikacin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Disk diffusion', 'Amikacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Agar diffusion', NULL, '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20-8', 'Amoxicillin+Clavulanate [Susceptibility] by Minimum inhibitory concentration (MIC)', 'http://loinc.org', 'Mikrobiologi Klinik', 'Amoxicilin-clavulanic acid (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Minimum Inhibitory Concentration (MIC)', 'Amoxicillin+Clavulanate', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'MIC', NULL, '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 21-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '21-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '21-6', 'Amoxicillin+Clavulanate [Susceptibility] by Disk diffusion (KB)', 'http://loinc.org', 'Mikrobiologi Klinik', 'Amoxicilin-clavulanic acid (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Disk diffusion', 'Amoxicillin+Clavulanate', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Agar diffusion', NULL, '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 28-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '28-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '28-1', 'Ampicillin [Susceptibility] by Minimum inhibitory concentration (MIC)', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ampicilin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Minimum Inhibitory Concentration (MIC)', 'Ampicillin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'MIC', 'ug/mL', '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29-9', 'Ampicillin [Susceptibility] by Disk diffusion (KB)', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ampicilin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Disk diffusion', 'Ampicillin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Agar diffusion', NULL, '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 532-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '532-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '532-2', 'Mycobacterium sp identified in Aspirate by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA aspirat', 'Permintaan & Hasil', 'Aspirat', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Asp', 'Nom', 'Organism specific culture', NULL, '1.0', '2.17', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 534-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '534-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '534-8', 'Mycobacterium sp identified in Cerebral spinal fluid by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA cairan otak', 'Permintaan & Hasil', 'Cairan otak', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'CSF', 'Nom', 'Organism specific culture', NULL, '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 535-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '535-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '535-5', 'Mycobacterium sp identified in Body fluid by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA cairan tubuh', 'Permintaan & Hasil', 'Cairan tubuh', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Body fld', 'Nom', 'Organism specific culture', NULL, '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 536-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '536-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '536-3', 'Mycobacterium sp identified in Bone marrow by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA sumsum tulang', 'Permintaan & Hasil', 'Sumsum tulang', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Bone mar', 'Nom', 'Organism specific culture', NULL, '1.0', '2.19', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 538-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '538-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '538-9', 'Mycobacterium sp identified in Synovial fluid by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA cairan sendi', 'Permintaan & Hasil', 'Cairan sendi', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Synv fld', 'Nom', 'Organism specific culture', NULL, '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 540-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '540-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '540-5', 'Mycobacterium sp identified in Tissue by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA jaringan', 'Permintaan & Hasil', 'Jaringan', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Tiss', 'Nom', 'Organism specific culture', NULL, '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 542-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '542-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '542-1', 'Mycobacterium sp identified in Wound by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA luka', 'Permintaan & Hasil', 'Luka', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Wound', 'Nom', 'Organism specific culture', NULL, '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 594-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '594-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '594-2', 'Leptospira sp identified in Specimen by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan leptospira lain-lain', 'Permintaan & Hasil', 'Spesimen', 'Nominal', NULL, 'Organism specific culture', 'Leptospira sp identified', 'Prid', 'Pt', 'XXX', 'Nom', 'Organism specific culture', NULL, '1.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 666-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '666-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '666-8', 'Microscopic observation [Identifier] in Specimen by India ink prep', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pewarnaan tinta india spesimen', 'Permintaan & Hasil', 'Spesimen', 'Nom', NULL, 'India ink preparation', 'Microscopic observation', 'Prid', 'Pt', 'XXX', 'Nom', 'India ink preparation', NULL, 'Both', '1.00', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 675-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '675-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '675-9', 'Enterobius vermicularis [Presence] in Specimen by Pinworm exam', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan enterobius', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'Pinworm examination', 'Enterobius vermicularis', 'PrThr', 'Pt', 'XXX', 'Ord', 'Pinworm examination', NULL, 'Both', '1.0', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 6455-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '6455-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '6455-0', 'Leptospira sp identified in Urine by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan leptospira urine', 'Permintaan & Hasil', 'Urine', 'Nominal', NULL, 'Organism specific culture', 'Leptospira sp identified', 'Prid', 'Pt', 'Urine', 'Nom', 'Organism specific culture', NULL, '1.0f', '2.19', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 10644-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '10644-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '10644-3', 'Arthropod identified in Specimen', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Identifikasi arthropoda (tuma, tungau, pinjal, kutu, arachnida, crustacea, Demodex)', 'Permintaan & Hasil', 'Spesimen', 'Nominal', NULL, NULL, 'Arthropod identified', 'Prid', 'Pt', 'XXX', 'Nom', NULL, NULL, 'Both', '1.0i', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 10671-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '10671-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '10671-6', 'Helminth identified in Specimen', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Identifikasi cacing /larva/proglotid cacing', 'Permintaan & Hasil', 'Spesimen', 'Nominal', NULL, NULL, 'Helminth identified', 'Prid', 'Pt', 'XXX', 'Nom', NULL, NULL, 'Both', '1.0i', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 10699-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '10699-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '10699-7', 'Onchocerca sp identified in Tissue by Wet preparation', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan Onchocerca', 'Permintaan & Hasil', 'Jaringan', 'Nominal', NULL, 'Wet preparation', 'Onchocerca sp identified', 'Prid', 'Pt', 'Tiss', 'Nom', 'Wet preparation', NULL, 'Both', '1.0i', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 10715-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '10715-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '10715-1', 'Schistosoma sp identified in Urine sediment by Light microscopy', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan Schistosoma', 'Permintaan & Hasil', 'Sedimen urine', 'Nominal', NULL, 'Microscopy.light', 'Schistosoma sp identified', 'Prid', 'Pt', 'Urine sed', 'Nom', 'Microscopy.light', NULL, 'Both', '1.0i', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 10850-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '10850-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '10850-6', 'Cyclospora cayetanensis [Presence] in Specimen', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Feses Cyclospora', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, NULL, 'Cyclospora cayetanensis', 'PrThr', 'Pt', 'XXX', 'Ord', NULL, NULL, 'Both', '1.0j-a', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 10857-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '10857-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '10857-1', 'Microsporidia identified in Specimen by Light microscopy', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan microsporidia', 'Permintaan & Hasil', 'Spesimen', 'Nominal', NULL, 'Microscopy.light', 'Microsporidia identified', 'Prid', 'Pt', 'XXX', 'Nom', 'Microscopy.light', NULL, 'Both', '1.0j-a', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 11034-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '11034-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '11034-6', 'Acetylcholine receptor binding Ab [Moles/volume] in Serum', 'http://loinc.org', 'Imunoserologi', 'Anti Reseptor Binding Asetilkolin (AChR)', 'Permintaan & Hasil', 'Serum', 'Quantitative', 'nmol/L', NULL, 'Acetylcholine receptor binding Ab', 'SCnc', 'Pt', 'Ser', 'Qn', NULL, NULL, '1.2', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 12261-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '12261-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '12261-4', 'Toxoplasma gondii IgG Ab [Titer] in Serum by Immunoassay', 'http://loinc.org', 'Imunoassay Parasit', 'Serologi IgM Toxoplasma (kuantitatif)', 'Permintaan & Hasil', 'Serum', 'Semi-Quantitative', '{titer}', 'IA', 'Toxoplasma gondii Ab.IgG', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IA', '{titer}', 'Both', '1.0j-a', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 12262-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '12262-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '12262-2', 'Toxoplasma gondii IgM Ab [Titer] in Serum by Immunoassay', 'http://loinc.org', 'Imunoassay Parasit', 'Serologi IgG Toxoplasma (kuantitatif)', 'Permintaan & Hasil', 'Serum', 'Semi-Quantitative', '{titer}', 'IA', 'Toxoplasma gondii Ab.IgM', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IA', '{titer}', 'Both', '1.0j-a', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 13317-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '13317-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '13317-3', 'Methicillin resistant Staphylococcus aureus [Presence] in Specimen by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Kultur MRSA/SA SSTI', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, NULL, 'Staphylococcus aureus.methicillin resistant isolate', 'PrThr', 'Pt', 'XXX', 'Ord', 'Organism specific culture', NULL, '1.0j-a', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 14569-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '14569-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '14569-8', '17-Hydroxyprogesterone [Moles/volume] in Serum or Plasma', 'http://loinc.org', 'Immunologi', '17 OHP konfirmasi', 'Permintaan & Hasil', 'Serum/ Plasma', 'Quantitative', 'nmol/L', 'LC-MS', '17-Hydroxyprogesterone', 'SCnc', 'Pt', 'Ser/Plas', 'Qn', NULL, 'nmol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 14603-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '14603-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '14603-5', 'Androstenedione [Moles/volume] in Serum or Plasma', 'http://loinc.org', 'Immunologi', 'Androstenidione', 'Permintaan & Hasil', 'Serum/ Plasma', 'Quantitative', 'nmol/L', NULL, 'Androstenedione', 'SCnc', 'Pt', 'Ser/Plas', 'Qn', NULL, 'nmol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 14675-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '14675-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '14675-3', 'Cortisol [Moles/volume] in Serum or Plasma', 'http://loinc.org', 'Immunologi', 'Cortisol', 'Permintaan & Hasil', 'Serum/ Plasma', 'Quantitative', 'nmol/L', NULL, 'Cortisol', 'SCnc', 'Pt', 'Ser/Plas', 'Qn', NULL, 'nmol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 14788-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '14788-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '14788-4', 'Helminth+Arthropod identified in Specimen by Rearing/Culture', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Kultur cacing', 'Permintaan & Hasil', 'Spesimen', 'Nominal', NULL, 'Rearing/Culture', 'Helminth+Arthropod identified', 'Prid', 'Pt', 'XXX', 'Nom', 'Rearing/Culture', NULL, 'Both', '1.0k', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 16280-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '16280-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '16280-0', 'Human papilloma virus DNA [Presence] in Specimen by Probe with amplification', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM HPV lain-lain', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, NULL, 'Human papilloma virus DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp', NULL, '1.0l', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 16693-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '16693-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '16693-4', 'Cryptococcus sp Ag [Presence] in Urine', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi Antigen Cryptococcus', 'Permintaan & Hasil', 'Urine', 'Ord', NULL, NULL, 'Cryptococcus sp Ag', 'PrThr', 'Pt', 'Urine', 'Ord', NULL, NULL, 'Both', '1.0l', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 18872-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '18872-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '18872-2', 'Capreomycin [Susceptibility]', 'http://loinc.org', 'Mikrobiologi Klinik', 'Kapreomisin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, NULL, 'Capreomycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', NULL, NULL, '1.0l', '2.19', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 18934-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '18934-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '18934-0', 'Isoniazid [Susceptibility]', 'http://loinc.org', 'Mikrobiologi Klinik', 'Isoniasid  (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, NULL, 'Isoniazid', 'Susc', 'Pt', 'Isolate', 'OrdQn', NULL, NULL, '1.0l', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 18935-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '18935-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '18935-7', 'Kanamycin [Susceptibility]', 'http://loinc.org', 'Mikrobiologi Klinik', 'Kanamisin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, NULL, 'Kanamycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', NULL, NULL, '1.0l', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 18959-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '18959-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '18959-7', 'Ofloxacin [Susceptibility]', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ofloksasin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, NULL, 'Ofloxacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', NULL, NULL, '1.0l', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 19023-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '19023-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '19023-1', 'Granulocytes/100 leukocytes in Blood by Automated count', 'http://loinc.org', 'Hematologi', 'Granulosit', 'Permintaan & Hasil', 'Darah', 'Quantitative', '%', 'Automated count', 'Granulocytes/100 leukocytes', 'NFr', 'Pt', 'Bld', 'Qn', 'Automated count', '%', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 19108-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '19108-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '19108-0', 'Histoplasma capsulatum Ag [Presence] in Serum', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi Antigen Histoplasma', 'Permintaan & Hasil', 'Serum', 'Ord', NULL, NULL, 'Histoplasma capsulatum Ag', 'PrThr', 'Pt', 'Ser', 'Ord', NULL, NULL, 'Both', '1.0l', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 19109-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '19109-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '19109-8', 'Histoplasma capsulatum Ag [Presence] in Specimen', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi Antigen Histoplasma', 'Permintaan & Hasil', 'Spesimen', 'Ord', NULL, NULL, 'Histoplasma capsulatum Ag', 'PrThr', 'Pt', 'XXX', 'Ord', NULL, NULL, 'Both', '1.01', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20373-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20373-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20373-7', 'Amikacin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Amikacin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Amikacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20374-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20374-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20374-5', 'Ampicillin+Sulbactam [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ampicillin+Sulbactam (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Ampicillin+Sulbactam', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20375-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20375-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20375-2', 'Clarithromycin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Clarithromycin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Clarithromycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20376-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20376-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20376-0', 'Clofazimine [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Clofazimine (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Clofazimine', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20377-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20377-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20377-8', 'Ciprofloxacin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ciprofloxacin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Ciprofloxacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20378-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20378-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20378-6', 'Ceftizoxime [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ceftizoxime (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Ceftizoxime', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20379-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20379-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20379-4', 'Doxycycline [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Doxycycline (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Doxycycline', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20380-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20380-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20380-2', 'Erythromycin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Erythromycin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Erythromycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20381-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20381-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20381-0', 'Ethambutol [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ethambutol (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Ethambutol', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20382-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20382-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20382-8', 'Ethionamide [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ethionamide (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Ethionamide', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20383-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20383-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20383-6', 'Isoniazid [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Isoniasid  (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Slow-growing mycobacteria', 'Isoniazid', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20384-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20384-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20384-4', 'Ofloxacin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ofloksasin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Slow-growing mycobacteria', 'Ofloxacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20385-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20385-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20385-1', 'rifAMPin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'rifAMPin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'rifAMPin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20386-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20386-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20386-9', 'Rifabutin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Rifabutin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Rifabutin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20387-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20387-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20387-7', 'Trimethoprim+Sulfamethoxazole [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Trimethoprim+Sulfamethoxazole (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Trimethoprim+Sulfamethoxazole', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20427-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20427-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20427-1', 'Acetylcholine receptor Ab [Moles/volume] in Serum', 'http://loinc.org', 'Imunoserologi', 'Anti Reseptor Asetilkolin (AChR)', 'Permintaan & Hasil', 'Serum', 'Quantitative', 'nmol/L', NULL, 'Acetylcholine receptor Ab', 'SCnc', 'Pt', 'Ser', 'Qn', NULL, NULL, '1.2', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20461-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20461-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20461-0', 'Pyrazinamide [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Pyrazinamide (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Pyrazinamide', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20462-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20462-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20462-8', 'Streptomycin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Streptomycin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Streptomycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0m', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20482-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20482-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20482-6', 'Granulocytes [#/volume] in Blood by Automated count', 'http://loinc.org', 'Hematologi', 'Granulosit', 'Permintaan & Hasil', 'Darah', 'Quantitative', '10*3/uL', 'Automated count', 'Granulocytes', 'NCnc', 'Pt', 'Bld', 'Qn', 'Automated count', '10*3/uL', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20781-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20781-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20781-1', 'Cryptosporidium sp [Presence] in Stool by Acid fast stain', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Feses parasit opportunistik : Cryptosporodium', 'Permintaan & Hasil', 'Feses', 'Ordinal', NULL, 'Acid fast stain', 'Cryptosporidium sp', 'PrThr', 'Pt', 'Stool', 'Ord', 'Acid fast stain', NULL, 'Both', '1.0m', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 20932-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '20932-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '20932-0', 'Parasite identified in Specimen by Inspection', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan parasit dari kultur cairan tubuh', 'Permintaan & Hasil', 'Spesimen', 'Nom', NULL, 'Inspection', 'Parasite identified', 'Prid', 'Pt', 'XXX', 'Nom', 'Inspection', NULL, 'Both', '1.0m', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 21415-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '21415-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '21415-5', 'Neisseria gonorrhoeae DNA [Presence] in Urethra by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae uretra (Real time PCR)', 'Permintaan & Hasil', 'Uretra', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'Urethra', 'Ord', 'Probe.amp.tar', NULL, '1.0m', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 21416-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '21416-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '21416-3', 'Neisseria gonorrhoeae DNA [Presence] in Urine by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae urin (Real time PCR)', 'Permintaan & Hasil', 'Urine', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'Urine', 'Ord', 'Probe.amp.tar', NULL, '1.0m', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 21498-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '21498-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '21498-1', 'Orientia tsutsugamushi IgG Ab [Titer] in Serum', 'http://loinc.org', 'Mikrobiologi Klinik', 'Titer IgG Anti Orientia tsutsugamushi', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', NULL, 'Orientia tsutsugamushi Ab.IgG', 'Titr', 'Pt', 'Ser', 'SemiQn', NULL, '{titer}', '1.0m', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 21613-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '21613-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '21613-5', 'Chlamydia trachomatis DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Chlamydia trachomatis DNA (PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Chlamydia trachomatis DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '1.0m', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 22087-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '22087-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '22087-1', 'Aspergillus sp Ab [Titer] in Serum', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi antibodi aspergillus', 'Permintaan & Hasil', 'Serum', 'SemiQn', '{titer}', NULL, 'Aspergillus sp Ab', 'Titr', 'Pt', 'Ser', 'SemiQn', NULL, '{titer}', 'Both', '1.0n', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 22238-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '22238-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '22238-0', 'Taenia solium larva Ab [Presence] in Serum', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Identifikasi sistiserkosis', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, NULL, 'Taenia solium larva Ab', 'PrThr', 'Pt', 'Ser', 'Ord', NULL, NULL, 'Both', '1.0n', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 22484-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '22484-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '22484-0', 'Rickettsia sp Ab [Titer] in Serum', 'http://loinc.org', 'Mikrobiologi Klinik', 'Rickettsia sp titer', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', NULL, 'Rickettsia sp Ab', 'Titr', 'Pt', 'Ser', 'SemiQn', NULL, '{titer}', '1.0n', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 22485-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '22485-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '22485-7', 'Orientia tsutsugamushi Ab [Titer] in Serum', 'http://loinc.org', 'Mikrobiologi Klinik', 'Titer Antibodi Orientia tsutsugamushi', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', NULL, 'Orientia tsutsugamushi Ab', 'Titr', 'Pt', 'Ser', 'SemiQn', NULL, '{titer}', '1.0n', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23105-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23105-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23105-0', 'Fly larvae identified in Specimen', 'http://loinc.org', 'Kultur Parasit', 'Identifkasi larva lalat', 'Permintaan & Hasil', 'Spesimen', 'Nominal', NULL, NULL, 'Fly larvae identified', 'Prid', 'Pt', 'XXX', 'Nom', NULL, NULL, 'Both', '1.0n', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23205-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23205-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23205-8', 'Leptospira sp DNA [Presence] in Body fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Leptospira patogen cairan tubuh (Real time PCR)', 'Permintaan & Hasil', 'Cairan tubuh', 'Ordinal', NULL, 'PCR', 'Leptospira sp DNA', 'PrThr', 'Pt', 'Body fld', 'Ord', 'Probe.amp.tar', NULL, '1.0n', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23206-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23206-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23206-6', 'Leptospira sp DNA [Presence] in Tissue by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Leptospira patogen jaringan (Real time PCR)', 'Permintaan & Hasil', 'Jaringan', 'Ordinal', NULL, 'PCR', 'Leptospira sp DNA', 'PrThr', 'Pt', 'Tiss', 'Ord', 'Probe.amp.tar', NULL, '1.0n', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23599-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23599-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23599-4', 'Leptospira sp identified in Tissue by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan leptospira jaringan', 'Permintaan & Hasil', 'Jaringan', 'Nominal', NULL, 'Organism specific culture', 'Leptospira sp identified', 'Prid', 'Pt', 'Tiss', 'Nom', 'Organism specific culture', NULL, '1.0n', '2.22', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23607-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23607-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23607-5', 'Capreomycin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Kapreomisin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Slow-growing mycobacteria', 'Capreomycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0n', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23608-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23608-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23608-3', 'cycloSERINE [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'cycloSERINE (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'cycloSERINE', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0n', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23609-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23609-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23609-1', 'Kanamycin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Kanamisin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Slow-growing mycobacteria', 'Kanamycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0n', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23610-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23610-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23610-9', 'Sparfloxacin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Sparfloxacin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Sparfloxacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0n', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23611-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23611-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23611-7', 'Para aminosalicylate [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Para aminosalicylate (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Para aminosalicylate', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0n', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23612-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23612-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23612-5', 'Azithromycin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Azithromycin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Azithromycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0n', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23613-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23613-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23613-3', 'Imipenem [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Imipenem (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Imipenem', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0n', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23614-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23614-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23614-1', 'Trimethoprim [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Trimethoprim (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Trimethoprim', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0n', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23615-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23615-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23615-8', 'Vancomycin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Vancomycin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Vancomycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0n', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23616-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23616-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23616-6', 'Viomycin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Viomycin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Viomycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '1.0n', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23660-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23660-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23660-4', 'Aspergillus sp Ab [Titer] in Serum by Immunoassay', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi antibodi aspergillus', 'Permintaan & Hasil', 'Serum', 'SemiQn', '{titer}', 'IA', 'Aspergillus sp Ab', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IA', '{titer}', 'Both', '1.0n', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23776-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23776-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23776-8', 'Rickettsia spotted fever group Ab [Presence] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'Antibodi Rickettsia spotted fever group', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, 'Immunofluorescence', 'Rickettsia spotted fever group Ab', 'PrThr', 'Pt', 'Ser', 'Ord', 'IF', NULL, '1.0n', '2.56', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23826-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23826-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23826-1', 'Bordetella pertussis DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Bordetella pertussis lain-lain  (Real time PCR)', 'Permintaan & Hasil', 'XXX', 'Ordinal', NULL, 'PCR', 'Bordetella pertussis DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '1.0n', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 23876-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '23876-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '23876-6', 'HIV 1 RNA [Units/volume] (viral load) in Plasma by Probe with signal amplification', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM HIV-1 (viral load)', 'Permintaan & Hasil', 'Plasma', 'Quantitative', '[IU]/mL', NULL, 'HIV 1 RNA', 'ACnc', 'Pt', 'Plas', 'Qn', 'Probe.amp.sig', '[IU]/mL', '1.0n', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 24111-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '24111-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '24111-7', 'Neisseria gonorrhoeae DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae lain-lain (Real time PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '1.0o', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25226-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25226-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25226-2', 'sulfiSOXAZOLE 300 ug/mL [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'sulfiSOXAZOLE 300 ug/mL (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'sulfiSOXAZOLE 300.0 ug/mL', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.0', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25310-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25310-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25310-4', 'Amoxicillin+Clavulanate [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Amoxicillin+Clavulanate (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Amoxicillin+Clavulanate', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.0', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25339-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25339-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25339-3', 'Echinococcus sp Ab [Presence] in Serum', 'http://loinc.org', 'Imunoassay Parasit', 'Serologi Echinococcus / kista hidatid', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, NULL, 'Echinococcus sp Ab', 'PrThr', 'Pt', 'Ser', 'Ord', NULL, NULL, 'Both', '2.0', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25366-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25366-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25366-6', 'cefOXitin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'cefOXitin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'cefOXitin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25367-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25367-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25367-4', 'cefTRIAXone [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'cefTRIAXone (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'cefTRIAXone', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.0', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25603-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25603-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25603-2', 'Rickettsia prowazekii IgG Ab [Titer] in Serum', 'http://loinc.org', 'Mikrobiologi Klinik', 'Titer IgG Anti Rickettsia prowazekii', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', NULL, 'Rickettsia prowazekii Ab.IgG', 'Titr', 'Pt', 'Ser', 'SemiQn', NULL, '{titer}', '2.00', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25604-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25604-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25604-0', 'Rickettsia prowazekii IgM Ab [Titer] in Serum', 'http://loinc.org', 'Mikrobiologi Klinik', 'Titer IgM Anti Rickettsia prowazekii', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', NULL, 'Rickettsia prowazekii Ab.IgM', 'Titr', 'Pt', 'Ser', 'SemiQn', NULL, '{titer}', '2.00', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25749-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25749-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25749-3', 'Rickettsia conorii IgG Ab [Titer] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'IgG Anti Rickettsia conorii', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', 'Immunofluorescence', 'Rickettsia conorii Ab.IgG', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IF', '{titer}', '2.00', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25750-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25750-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25750-1', 'Rickettsia conorii IgM Ab [Titer] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'IgM Anti Rickettsia conorii', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', 'Immunofluorescence', 'Rickettsia conorii Ab.IgM', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IF', '{titer}', '2.00', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25751-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25751-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25751-9', 'Rickettsia prowazekii IgG Ab [Titer] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'IgG Anti Rickettsia prowazekii', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', 'Immunofluorescence', 'Rickettsia prowazekii Ab.IgG', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IF', '{titer}', '2.00', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25752-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25752-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25752-7', 'Rickettsia prowazekii IgM Ab [Titer] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'IgM Anti Rickettsia prowazekii', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', 'Immunofluorescence', 'Rickettsia prowazekii Ab.IgM', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IF', '{titer}', '2.00', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 25800-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '25800-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '25800-4', 'Tobramycin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Tobramycin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Tobramycin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.0', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 26660-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '26660-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '26660-1', 'Toxocara sp Ab [Presence] in Serum', 'http://loinc.org', 'Imunoassay Parasit', 'Serologi Toxocara', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, NULL, 'Toxocara sp Ab', 'PrThr', 'Pt', 'Ser', 'Ord', NULL, NULL, 'Both', '2.0', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 26704-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '26704-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '26704-7', 'Isospora belli [Presence] in Stool by Immunofluorescence', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Feses parasit opportunistik : Isospora', 'Permintaan & Hasil', 'Feses', 'Ordinal', NULL, 'IF', 'Isospora belli', 'PrThr', 'Pt', 'Stool', 'Ord', 'IF', NULL, 'Both', '2.0', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 27999-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '27999-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '27999-2', 'Toxoplasma gondii DNA [Presence] in Amniotic fluid by NAA with probe detection', 'http://loinc.org', 'Tes Molekuler Parasit', 'PCR Toxoplasma', 'Permintaan & Hasil', 'Cairan amnion', 'Ord', NULL, 'Probe.amp.tar', 'Toxoplasma gondii DNA', 'PrThr', 'Pt', 'Amnio fld', 'Ord', 'Probe.amp.tar', NULL, 'Both', '2.00', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29541-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29541-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29541-0', 'HIV 1 RNA [Log #/volume] (viral load) in Serum or Plasma by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM HIV-1 (viral load)', 'Permintaan & Hasil', 'Serum/plasma', 'Quantitative', '{log_copies}/mL', NULL, 'HIV 1 RNA', 'LnCnc', 'Pt', 'Ser/Plas', 'Qn', 'Probe.amp.tar', '{log_copies}/mL', '2.03', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29573-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29573-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29573-3', 'Phenylalanine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Phenylalanine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Phenylalanine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29575-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29575-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29575-8', 'Thyrotropin [Units/volume] in DBS', 'http://loinc.org', 'Immunologi', 'TSH neonatus', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'IU/L', NULL, 'Thyrotropin', 'ACnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'm[IU]/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29609-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29609-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29609-5', 'Hepatitis C virus RNA [Units/volume] (viral load) in Serum or Plasma by Probe with signal amplification', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM HCV serum/plasma (viral load)', 'Permintaan & Hasil', 'Serum/plasma', 'Quantitative', '[IU]/mL', NULL, 'Hepatitis C virus RNA', 'ACnc', 'Pt', 'Ser/Plas', 'Qn', 'Probe.amp.sig', '[IU]/mL', '2.03', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29665-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29665-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29665-7', 'Rickettsia conorii Ab [Titer] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'Titer Antibodi Rickettsia conorii', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', 'Immunofluorescence', 'Rickettsia conorii Ab', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IF', '{titer}', '2.03', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29702-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29702-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29702-8', 'Rickettsia conorii Ab [Presence] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'Antibodi Rickettsia conorii', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, 'Immunofluorescence', 'Rickettsia conorii Ab', 'PrThr', 'Pt', 'Ser', 'Ord', 'IF', NULL, '2.03', '2.56', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29705-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29705-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29705-1', 'Rickettsia rickettsii Ab [Titer] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'Titer Antibodi Rickettsia rickettsii', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', 'Immunofluorescence', 'Rickettsia rickettsii Ab', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IF', '{titer}', '2.03', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29706-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29706-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29706-9', 'Rickettsia rickettsii Ab [Presence] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'Antibodi  Rickettsia rickettsii', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, 'Immunofluorescence', 'Rickettsia rickettsii Ab', 'PrThr', 'Pt', 'Ser', 'Ord', 'IF', NULL, '2.03', '2.56', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29709-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29709-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29709-3', 'Rickettsia prowazekii Ab [Titer] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'Titer Antibodi Rickettsia prowazekii', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', 'Immunofluorescence', 'Rickettsia prowazekii Ab', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IF', '{titer}', '2.03', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29710-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29710-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29710-1', 'Rickettsia prowazekii Ab [Presence] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'Antibodi Rickettsia prowazekii', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, 'Immunofluorescence', 'Rickettsia prowazekii Ab', 'PrThr', 'Pt', 'Ser', 'Ord', 'IF', NULL, '2.03', '2.56', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29712-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29712-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29712-7', 'Rickettsia typhi Ab [Presence] in Serum by Immunofluorescence', 'http://loinc.org', 'Mikrobiologi Klinik', 'Antibodi Rickettsia typhi', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, 'Immunofluorescence', 'Rickettsia typhi Ab', 'PrThr', 'Pt', 'Ser', 'Ord', 'IF', NULL, '2.03', '2.56', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29904-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29904-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29904-0', 'Toxoplasma gondii DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Tes Molekuler Parasit', 'PCR Toxoplasma', 'Permintaan & Hasil', 'Spesimen', 'Ord', NULL, 'Probe.amp.tar', 'Toxoplasma gondii DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, 'Both', '2.04', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 29905-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '29905-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '29905-7', 'Entamoeba histolytica Ag [Presence] in Stool by Immunoassay', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Feses Amoebiasis', 'Permintaan & Hasil', 'Feses', 'Ordinal', NULL, 'IA', 'Entamoeba histolytica Ag', 'PrThr', 'Pt', 'Stool', 'Ord', 'IA', NULL, 'Both', '2.04', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 30045-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '30045-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '30045-9', 'Mycobacterium sp identified in Dialysis fluid by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA cairan dialisis', 'Permintaan & Hasil', 'Cairan dialisis', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Dial fld', 'Nom', 'Organism specific culture', NULL, '2.04', '2.21', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 30246-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '30246-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '30246-3', 'Cytomegalovirus DNA [Presence] in Serum or Plasma by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV serum/ plasma kualitatif (PCR)', 'Permintaan & Hasil', 'Serum/Plasma', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'Ser/Plas', 'Ord', 'Probe.amp.tar', NULL, '2.04', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 30247-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '30247-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '30247-1', 'Cytomegalovirus DNA [#/volume] (viral load) in Serum or Plasma by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV serum/ plasma viral load (PCR)', 'Permintaan & Hasil', 'Serum/Plasma', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'Ser/Plas', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.04', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 30326-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '30326-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '30326-3', 'Cytomegalovirus DNA [Presence] in Cerebral spinal fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV cairan otak kualitatif (PCR)', 'Permintaan & Hasil', 'Cairan otak', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'CSF', 'Ord', 'Probe.amp.tar', NULL, '2.04', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 30394-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '30394-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '30394-1', 'Granulocytes [#/volume] in Blood', 'http://loinc.org', 'Hematologi', 'Granulosit', 'Permintaan & Hasil', 'Darah', 'Quantitative', '10*3/uL', NULL, 'Granulocytes', 'NCnc', 'Pt', 'Bld', 'Qn', NULL, '10*3/uL', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 30395-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '30395-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '30395-8', 'Granulocytes/100 leukocytes in Blood', 'http://loinc.org', 'Hematologi', 'Granulosit', 'Permintaan & Hasil', 'Darah', 'Quantitative', '%', NULL, 'Granulocytes/100 leukocytes', 'NFr', 'Pt', 'Bld', 'Qn', NULL, '%', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 31039-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '31039-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '31039-1', 'Moxifloxacin [Susceptibility]', 'http://loinc.org', 'Mikrobiologi Klinik', 'Moksifloksasin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, NULL, 'Moxifloxacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', NULL, NULL, '2.05', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 31606-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '31606-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '31606-7', 'Orientia tsutsugamushi IgG Ab [Units/volume] in Serum', 'http://loinc.org', 'Mikrobiologi Klinik', 'IgG Anti Orientia tsutsugamushi', 'Permintaan & Hasil', 'Serum', 'Quantitative', '[arb''U]/mL', NULL, 'Orientia tsutsugamushi Ab.IgG', 'ACnc', 'Pt', 'Ser', 'Qn', NULL, '[arb''U]/mL', '2.07', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 31788-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '31788-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '31788-3', 'Cryptococcus sp Ag [Presence] in Cerebral spinal fluid', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi Antigen Cryptococcus', 'Permintaan & Hasil', 'Cairan otak', 'Ord', NULL, NULL, 'Cryptococcus sp Ag', 'PrThr', 'Pt', 'CSF', 'Ord', NULL, NULL, 'Both', '2.07', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 31790-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '31790-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '31790-9', 'Cryptococcus sp Ag [Presence] in Serum', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi Antigen Cryptococcus', 'Permintaan & Hasil', 'Serum', 'Ord', NULL, NULL, 'Cryptococcus sp Ag', 'PrThr', 'Pt', 'Ser', 'Ord', NULL, NULL, 'Both', '2.07', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 32186-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '32186-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '32186-9', 'Microscopic observation [Identifier] in Penis by Tzanck smear', 'http://loinc.org', 'Mikrobiologi Klinik', 'Pemeriksaan Tzank smear', 'Permintaan & Hasil', 'Penis', 'Nominal', NULL, 'Tzanck smear', 'Microscopic observation', 'Prid', 'Pt', 'Penis', 'Nom', 'Tzanck smear', NULL, '2.07', '2.21', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 32187-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '32187-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '32187-7', 'Microscopic observation [Identifier] in Skin by Tzanck smear', 'http://loinc.org', 'Mikrobiologi Klinik', 'Pemeriksaan Tzank smear', 'Permintaan & Hasil', 'Kulit', 'Nominal', NULL, 'Tzanck smear', 'Microscopic observation', 'Prid', 'Pt', 'Skin', 'Nom', 'Tzanck smear', NULL, '2.07', '2.21', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 32705-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '32705-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '32705-6', 'Neisseria gonorrhoeae DNA [Presence] in Vaginal fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae cairan vagina (Real time PCR)', 'Permintaan & Hasil', 'Vagina', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'Vag', 'Ord', 'Probe.amp.tar', NULL, '2.09', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 32819-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '32819-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '32819-5', 'Microsporidia identified in Stool by Trichrome stain', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan microsporidia', 'Permintaan & Hasil', 'Feses', 'Nominal', NULL, 'Trichrome stain', 'Microsporidia identified', 'Prid', 'Pt', 'Stool', 'Nom', 'Trichrome stain', NULL, 'Both', '2.09', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 33006-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '33006-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '33006-8', 'Cytomegalovirus DNA [#/volume] (viral load) in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV lain-lain viral load (PCR)', 'Permintaan & Hasil', 'Spesimen', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'XXX', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.09', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 33278-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '33278-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '33278-3', 'Acetylcholine receptor blocking Ab [Moles/volume] in Serum', 'http://loinc.org', 'Imunoserologi', 'Anti Reseptor Bloker Asetilkolin (AChR)', 'Permintaan & Hasil', 'Serum', 'Quantitative', 'nmol/L', NULL, 'Acetylcholine receptor blocking Ab', 'SCnc', 'Pt', 'Ser', 'Qn', NULL, NULL, '1.2', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 33279-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '33279-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '33279-1', 'Acetylcholine receptor modulation Ab [Moles/volume] in Serum', 'http://loinc.org', 'Imunoserologi', 'Anti Reseptor Modulasi Asetilkolin (AChR)', 'Permintaan & Hasil', 'Serum', 'Quantitative', 'nmol/L', NULL, 'Acetylcholine receptor modulation Ab', 'SCnc', 'Pt', 'Ser', 'Qn', NULL, NULL, '1.2', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 33455-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '33455-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '33455-7', 'Appearance of Sputum', 'http://loinc.org', 'Mikrobiologi Klinik', 'Pemeriksaan visual sputum', 'Hasil', 'Sputum', 'Nominal', NULL, NULL, 'Appearance', 'Aper', 'Pt', 'Sputum', 'Nom', NULL, NULL, '2.09', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 33897-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '33897-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '33897-0', 'Orientia tsutsugamushi IgM Ab [Presence] in Serum or Plasma', 'http://loinc.org', 'Mikrobiologi Klinik', 'IgM Anti Orientia tsutsugamushi', 'Permintaan & Hasil', 'Serum/plasma', 'Ordinal', NULL, NULL, 'Orientia tsutsugamushi Ab.IgM', 'PrThr', 'Pt', 'Ser/Plas', 'Ord', NULL, NULL, '2.09', '2.56', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 34719-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '34719-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '34719-5', 'Cytomegalovirus DNA [Presence] in Amniotic fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV cairan amnion kualitatif (PCR)', 'Permintaan & Hasil', 'Cairan amnion', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'Amnio fld', 'Ord', 'Probe.amp.tar', NULL, '2.11', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 34720-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '34720-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '34720-3', 'Cytomegalovirus DNA [Units/volume] (viral load) in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV lain-lain viral load (PCR)', 'Permintaan & Hasil', 'Spesimen', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'ACnc', 'Pt', 'XXX', 'Qn', 'Probe.amp.tar', '[IU]/mL', '2.11', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 35270-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '35270-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '35270-8', 'Candida sp Ab [Presence] in Serum by Immune diffusion (ID)', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi antibodi Candida ICT', 'Permintaan & Hasil', 'Serum', 'Ord', NULL, 'Immune diffusion', 'Candida sp Ab', 'PrThr', 'Pt', 'Ser', 'Ord', 'Immune diffusion', NULL, 'Both', '2.12', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 35401-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '35401-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '35401-9', 'Cytomegalovirus DNA [Presence] in Bronchial specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV bronkus kualitatif (PCR)', 'Permintaan & Hasil', 'Bronkus', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'Bronchial', 'Ord', 'Probe.amp.tar', NULL, '2.13', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 35491-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '35491-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '35491-0', 'Leptospira sp DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Leptospira patogen spesimen (Real time PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Leptospira sp DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '2.13', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 35571-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '35571-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '35571-9', 'Tyrosine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Tyrosine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Tyrosine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 35572-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '35572-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '35572-7', 'Phenylalanine/Tyrosine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Phenylalanine/Tyrosine', 'Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Phenylalanine/Tyrosine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 35734-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '35734-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '35734-3', 'Histoplasma capsulatum Ag [Presence] in Urine', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi Antigen Histoplasma', 'Permintaan & Hasil', 'Urine', 'Ord', NULL, NULL, 'Histoplasma capsulatum Ag', 'PrThr', 'Pt', 'Urine', 'Ord', NULL, NULL, 'Both', '2.13', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 35735-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '35735-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '35735-0', 'Neisseria gonorrhoeae DNA [Presence] in Conjunctival specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae konjungtiva (Real time PCR)', 'Permintaan & Hasil', 'Konjungtiva', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'Cnjt', 'Ord', 'Probe.amp.tar', NULL, '2.13', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 35740-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '35740-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '35740-0', 'Rickettsia sp IgG and IgM panel - Serum', 'http://loinc.org', 'Mikrobiologi Klinik', 'Panel IgG dan IgM Anti Rickettsia sp', 'Permintaan', 'Serum', 'Quantitative', NULL, NULL, 'Rickettsia sp Ab.IgG & IgM panel', '-', 'Pt', 'Ser', 'Qn', NULL, NULL, '2.13', '2.42', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 35876-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '35876-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '35876-2', 'Rickettsia sp IgM Ab [Units/volume] in Serum', 'http://loinc.org', 'Mikrobiologi Klinik', 'IgM Anti Rickettsia sp', 'Permintaan & Hasil', 'Serum', 'Quantitative', '[arb''U]/mL', NULL, 'Rickettsia sp Ab.IgM', 'ACnc', 'Pt', 'Ser', 'Qn', NULL, '[arb''U]/mL', '2.13', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 35877-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '35877-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '35877-0', 'Rickettsia sp IgG Ab [Units/volume] in Serum', 'http://loinc.org', 'Mikrobiologi Klinik', 'IgG Anti Rickettsia sp', 'Permintaan & Hasil', 'Serum', 'Quantitative', '[arb''U]/mL', NULL, 'Rickettsia sp Ab.IgG', 'ACnc', 'Pt', 'Ser', 'Qn', NULL, '[arb''U]/mL', '2.13', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 38402-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '38402-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '38402-4', 'Parasite identified in Tissue', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan parasit dari jaringan', 'Permintaan & Hasil', 'Jaringan', 'Nominal', NULL, NULL, 'Parasite identified', 'Prid', 'Pt', 'Tiss', 'Nom', NULL, NULL, 'Both', '2.14', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 38403-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '38403-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '38403-2', 'Cyclospora sp Ag [Presence] in Stool by Immunoassay', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Feses Cyclospora', 'Permintaan & Hasil', 'Feses', 'Ordinal', NULL, 'IA', 'Cyclospora sp Ag', 'PrThr', 'Pt', 'Stool', 'Ord', 'IA', NULL, 'Both', '2.14', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 38416-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '38416-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '38416-4', 'Parasite identified in Body fluid by Inspection', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan parasit dari cairan tubuh', 'Permintaan & Hasil', 'Cairan tubuh', 'Nominal', NULL, 'Inspection', 'Parasite identified', 'Prid', 'Pt', 'Body fld', 'Nom', 'Inspection', NULL, 'Both', '2.14', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 39003-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '39003-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '39003-9', 'Cytomegalovirus DNA [#/volume] (viral load) in Cerebral spinal fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV cairan otak viral load (PCR)', 'Permintaan & Hasil', 'Cairan otak', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'CSF', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.15', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 40459-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '40459-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '40459-0', 'Hepatitis B virus DNA [Log #/volume] (viral load) in Serum by Probe with signal amplification', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM HBV serum (viral load)', 'Permintaan & Hasil', 'Serum', 'Quantitative', '{Log_copies}/mL', NULL, 'Hepatitis B virus DNA', 'LnCnc', 'Pt', 'Ser', 'Qn', 'Probe.amp.sig', '{Log_copies}/mL', '2.15', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 41417-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '41417-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '41417-7', 'Filaria Ab [Units/volume] in Serum by Immunoassay', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan filaria dan identifikasi mikrofilaria', 'Permintaan & Hasil', 'Serum', 'Quantitative', '[arb''U]/mL', 'IA', 'Filaria Ab', 'ACnc', 'Pt', 'Ser', 'Qn', 'IA', '[arb''U]/mL', 'Both', '2.16', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 41429-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '41429-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '41429-2', 'Acanthamoeba sp DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Tes Molekuler Parasit', 'PCR Acanthamoeba', 'Permintaan & Hasil', 'Spesimen', 'Ord', NULL, 'Probe.amp.tar', 'Acanthamoeba sp DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, 'Both', '2.16', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 41494-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '41494-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '41494-6', 'Gatifloxacin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Gatifloxacin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Gatifloxacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.16', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 41500-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '41500-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '41500-0', 'Linezolid [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Linezolid (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Linezolid', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.16', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 41502-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '41502-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '41502-6', 'Moxifloxacin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Moksifloksasin (Uji resistansi)', 'Hasil', 'Isolat', 'OrdQn', NULL, 'Slow-growing mycobacteria', 'Moxifloxacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.16', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 41504-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '41504-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '41504-2', 'Norfloxacin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Norfloxacin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Norfloxacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.16', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 42233-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '42233-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '42233-7', 'Acetylcholine receptor ganglionic neuronal Ab [Moles/volume] in Serum', 'http://loinc.org', 'Imunoserologi', 'Anti Reseptor Ganglionic Neuronal Asetilkolin (AChR)', 'Permintaan & Hasil', 'Serum', 'Quantitative', 'nmol/mL', NULL, 'Acetylcholine receptor ganglionic neuronal Ab', 'SCnc', 'Pt', 'Ser', 'Qn', NULL, NULL, '1.2', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 42626-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '42626-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '42626-2', 'Toxoplasma gondii DNA [Presence] in Cerebral spinal fluid by NAA with probe detection', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan Toxoplasma dari cairan otak/LCS', 'Permintaan & Hasil', 'Cairan otak', 'Ordinal', NULL, 'Probe.amp.tar', 'Toxoplasma gondii DNA', 'PrThr', 'Pt', 'CSF', 'Ord', 'Probe.amp.tar', NULL, 'Both', '2.16', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 42892-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '42892-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '42892-0', 'Citrulline [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Citrulline', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Citrulline', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 42928-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '42928-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '42928-2', 'Filaria Ag [Presence] in Serum', 'http://loinc.org', 'Imunoassay Parasit', 'Serologi filaria (rapid test)', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, NULL, 'Filaria Ag', 'PrThr', 'Pt', 'Ser', 'Ord', NULL, NULL, 'Both', '2.16', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 42950-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '42950-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '42950-6', 'Toxocara canis Ab [Titer] in Specimen', 'http://loinc.org', 'Imunoassay Parasit', 'Serologi Toxocara', 'Permintaan & Hasil', 'Spesimen', 'Semi-Quantitative', '{titer}', NULL, 'Toxocara canis Ab', 'Titr', 'Pt', 'XXX', 'SemiQn', NULL, '{titer}', 'Both', '2.16', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 43913-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '43913-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '43913-3', 'Bordetella pertussis DNA [Presence] in Nasopharynx by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Bordetella pertussis nasofaring (Real time PCR)', 'Permintaan & Hasil', 'Nph', 'Ordinal', NULL, 'PCR', 'Bordetella pertussis DNA', 'PrThr', 'Pt', 'Nph', 'Ord', 'Probe.amp.tar', NULL, '2.17', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 44330-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '44330-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '44330-9', 'Isospora belli [Presence] in Stool', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Feses parasit opportunistik : Isospora', 'Permintaan & Hasil', 'Feses', 'Ordinal', NULL, NULL, 'Isospora belli', 'PrThr', 'Pt', 'Stool', 'Ord', NULL, NULL, 'Both', '2.17', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 44524-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '44524-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '44524-7', 'Histoplasma capsulatum Ag [Presence] in Urine by Immunoassay', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi Antigen Histoplasma', 'Permintaan & Hasil', 'Urine', 'Ord', NULL, 'IA', 'Histoplasma capsulatum Ag', 'PrThr', 'Pt', 'Urine', 'Ord', 'IA', NULL, 'Both', '2.17', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 44525-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '44525-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '44525-4', 'Histoplasma capsulatum Ag [Presence] in Serum by Immunoassay', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi Antigen Histoplasma', 'Permintaan & Hasil', 'Serum', 'Ord', NULL, 'IA', 'Histoplasma capsulatum Ag', 'PrThr', 'Pt', 'Ser', 'Ord', 'IA', NULL, 'Both', '2.17', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 44545-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '44545-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '44545-2', 'Human papilloma virus DNA [Presence] in Urethra by Probe', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM HPV uretra', 'Permintaan & Hasil', 'Uretra', 'Ordinal', NULL, NULL, 'Human papilloma virus DNA', 'PrThr', 'Pt', 'Urethra', 'Ord', 'Probe', NULL, '2.17', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 44550-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '44550-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '44550-2', 'Human papilloma virus DNA [Presence] in Cervix by Probe', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM HPV serviks', 'Permintaan & Hasil', 'Serviks', 'Ordinal', NULL, NULL, 'Human papilloma virus DNA', 'PrThr', 'Pt', 'Cvx', 'Ord', 'Probe', NULL, '2.17', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 44551-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '44551-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '44551-0', 'Human papilloma virus DNA [Presence] in Tissue by Probe', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM HPV jaringan', 'Permintaan & Hasil', 'Jaringan', 'Ordinal', NULL, NULL, 'Human papilloma virus DNA', 'PrThr', 'Pt', 'Tiss', 'Ord', 'Probe', NULL, '2.17', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 44871-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '44871-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '44871-2', 'HIV 1 proviral DNA [Presence] in Blood by NAA with probe detection', 'http://loinc.org', 'Molekuler', 'HIV pada anak usia <18 bulan', 'Permintaan & Hasil', 'Dried Blood Spot', 'Ordinal', NULL, 'PCR', 'HIV 1 proviral DNA', 'PrThr', 'Pt', 'Bld', 'Ord', 'Probe.amp.tar', 'MICRO', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47387-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47387-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47387-6', 'Neisseria gonorrhoeae DNA [Presence] in Genital specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae genital (Real time PCR)', 'Permintaan & Hasil', 'Genital', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'Genital', 'Ord', 'Probe.amp.tar', NULL, '2.19', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47539-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47539-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47539-2', '3-Methylhistidine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', '3-Methylhistidine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, '3-Methylhistidine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47551-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47551-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47551-7', 'Alanine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Alanine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Alanine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47562-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47562-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47562-4', 'Arginine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Arginine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Arginine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47573-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47573-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47573-1', 'Aspartate [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Aspartate', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Aspartate', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47623-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47623-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47623-4', 'Glutamate [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Glutamate', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Glutamate', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47633-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47633-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47633-3', 'Glycine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Glycine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Glycine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47643-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47643-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47643-2', 'Histidine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Histidine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Histidine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47689-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47689-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47689-5', 'Lysine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Lysine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Lysine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47700-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47700-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47700-0', 'Methionine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Methionine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Methionine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47732-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47732-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47732-3', 'Proline [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Proline', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Proline', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47742-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47742-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47742-2', 'Serine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Serine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Serine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47784-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47784-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47784-4', 'Threonine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Threonine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Threonine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 47799-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '47799-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '47799-2', 'Valine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Valine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Valine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 48869-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '48869-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '48869-2', 'Rickettsia sp DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Rickettsia sp (PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Rickettsia sp DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '2.21', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 49101-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '49101-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '49101-9', 'Helicobacter pylori DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Helicobacter pylori spesimen (Real time PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Helicobacter pylori DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '2.21', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 49127-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '49127-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '49127-4', 'Rickettsia sp identified in Specimen by Sequencing', 'http://loinc.org', 'Mikrobiologi Klinik', 'Identifikasi Rickettsia sp (Sequencing)', 'Permintaan & Hasil', 'Spesimen', 'Nominal', NULL, 'Sequencing', 'Rickettsia sp identified', 'Prid', 'Pt', 'XXX', 'Nom', 'Sequencing', NULL, '2.21', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 49347-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '49347-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '49347-8', 'Cytomegalovirus DNA [#/volume] (viral load) in Urine by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV urin viral load (PCR)', 'Permintaan & Hasil', 'Urine', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'Urine', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.22', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 49348-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '49348-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '49348-6', 'Cytomegalovirus DNA [#/volume] (viral load) in Amniotic fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV cairan amnion viral load (PCR)', 'Permintaan & Hasil', 'Cairan amnion', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'Amnio fld', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.22', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 49349-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '49349-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '49349-4', 'Cytomegalovirus DNA [#/volume] (viral load) in Bronchoalveolar lavage by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV BAL viral load (PCR)', 'Permintaan & Hasil', 'BAL', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'BAL', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.22', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 49350-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '49350-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '49350-2', 'Cytomegalovirus DNA [#/volume] (viral load) in Bone marrow by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV sumsum tulang viral load (PCR)', 'Permintaan & Hasil', 'Sumsum tulang', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'Bone mar', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.22', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 49671-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '49671-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '49671-1', 'Neisseria meningitidis DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria meningitidis spesimen (Real time PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Neisseria meningitidis DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '2.22', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 49672-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '49672-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '49672-9', 'Streptococcus pneumoniae DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Streptococcus pneumoniae spesimen (Real time PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Streptococcus pneumoniae DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '2.22', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 50326-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '50326-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '50326-8', 'Neisseria gonorrhoeae DNA [Presence] in Specimen from Donor by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae donor (Real time PCR)', 'Permintaan & Hasil', 'Spesimen donor', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'XXX^Donor', 'Ord', 'Probe.amp.tar', NULL, '2.22', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 50630-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '50630-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '50630-3', 'Gentamicin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Gentamicin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Gentamicin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.22', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 50631-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '50631-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '50631-1', 'Cefepime [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Cefepime (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Cefepime', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.22', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 50632-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '50632-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '50632-9', 'Cefotaxime [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Cefotaxime (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Cefotaxime', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.22', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 50687-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '50687-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '50687-3', 'Plasmodium sp Ag [Presence] in Blood', 'http://loinc.org', 'Imunoassay Parasit', 'Serologi malaria (rapid test)', 'Permintaan & Hasil', 'Darah', 'Ordinal', NULL, NULL, 'Plasmodium sp Ag', 'PrThr', 'Pt', 'Bld', 'Ord', NULL, NULL, 'Both', '2.22', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 51588-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '51588-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '51588-2', 'Granulocytes [#/volume] in Blood by Manual count', 'http://loinc.org', 'Hematologi', 'Granulosit', 'Permintaan & Hasil', 'Darah', 'Quantitative', '10*3/uL', 'Manual count', 'Granulocytes', 'NCnc', 'Pt', 'Bld', 'Qn', 'Manual count', '10*3/uL', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 52988-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '52988-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '52988-3', 'Leptospira sp DNA [Presence] in Cerebral spinal fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Leptospira patogen cairan otak (Real time PCR)', 'Permintaan & Hasil', 'Cairan otak', 'Ordinal', NULL, 'PCR', 'Leptospira sp DNA', 'PrThr', 'Pt', 'CSF', 'Ord', 'Probe.amp.tar', NULL, '2.24', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 52989-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '52989-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '52989-1', 'Leptospira sp DNA [Presence] in Blood by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Leptospira patogen darah (Real time PCR)', 'Permintaan & Hasil', 'Darah', 'Ordinal', NULL, 'PCR', 'Leptospira sp DNA', 'PrThr', 'Pt', 'Bld', 'Ord', 'Probe.amp.tar', NULL, '2.24', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 52990-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '52990-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '52990-9', 'Leptospira sp DNA [Presence] in Urine by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Leptospira patogen urine (Real time PCR)', 'Permintaan & Hasil', 'Urine', 'Ordinal', NULL, 'PCR', 'Leptospira sp DNA', 'PrThr', 'Pt', 'Urine', 'Ord', 'Probe.amp.tar', NULL, '2.24', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53062-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53062-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53062-6', 'Argininosuccinate [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Argininosuccinate', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Argininosuccinate', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53150-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53150-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53150-9', 'Alanine+Beta Alanine+Sarcosine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Alanine+Beta Alanine+Sarcosine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Alanine+Beta Alanine+Sarcosine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53151-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53151-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53151-7', 'Valine/Phenylalanine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Valine/Phenylalanine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Valine/Phenylalanine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53152-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53152-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53152-5', 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53153-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53153-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53153-3', 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline/Phenylalanine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline/Phenylalanine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline/Phenylalanine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53154-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53154-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53154-1', 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline/Alanine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline/Alanine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline/Alanine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53155-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53155-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53155-8', 'Asparagine+Ornithine [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Asparagine+Ornithine', 'Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Asparagine+Ornithine', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53156-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53156-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53156-6', 'Methionine/Phenylalanine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Methionine/Phenylalanine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Methionine/Phenylalanine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53157-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53157-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53157-4', 'Citrulline/Phenylalanine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Citrulline/Phenylalanine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Citrulline/Phenylalanine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53158-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53158-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53158-2', 'Homocitrulline [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Homocitrulline', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Homocitrulline', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53159-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53159-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53159-0', 'Tryptophan [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Tryptophan', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Tryptophan', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53200-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53200-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53200-2', 'Argininosuccinate/Arginine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Argininosuccinate/Arginine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Argininosuccinate/Arginine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53231-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53231-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53231-7', 'Succinylacetone [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Succinylacetone', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Succinylacetone', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53232-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53232-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53232-5', '5-Oxoproline+Pipecolate [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', '5-Oxoproline+Pipecolate', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, '5-Oxoproline+Pipecolate', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53261-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53261-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53261-4', 'Amino acid newborn screen panel', 'http://loinc.org', 'Immunologi', 'Skrining asam amino bayi baru lahir', 'Permintaan', 'Dried Blood Spot', NULL, NULL, NULL, 'Amino acid newborn screen panel', 'SCnc', 'Pt', 'Bld.dot', '-', NULL, 'PANEL.CHEM', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53340-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53340-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53340-6', '17-Hydroxyprogesterone [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', '17 OHP neonatus', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'nmol/L', 'Fluoroimmunoassay', '17-Hydroxyprogesterone', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'nmol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53342-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53342-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53342-2', '21-Deoxycortisol [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', '21-Deoxycortisol', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'nmol/L', NULL, '21-Deoxycortisol', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'nmol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53344-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53344-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53344-8', 'Androstenedione [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Androstenidione', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'nmol/L', NULL, 'Androstenedione', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'nmol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53346-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53346-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53346-3', 'Cortisol [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Cortisol', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'nmol/L', NULL, 'Cortisol', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'nmol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53392-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53392-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53392-7', 'Proline/Phenylalanine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Proline/Phenylalanine', 'Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Proline/Phenylalanine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53393-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53393-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53393-5', 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline+Valine/Phenylalanine+Tyrosine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline+Valine/Phenylalanine+Tyrosine', 'Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Alloisoleucine+Isoleucine+Leucine+Hydroxyproline+Valine/Phenylalanine+Tyrosine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53394-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53394-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53394-3', '5-Oxoproline+Pipecolate/Phenylalanine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', '5-Oxoproline+Pipecolate/Phenylalanine', 'Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, '5-Oxoproline+Pipecolate/Phenylalanine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53395-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53395-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53395-0', 'Asparagine+Ornithine/Serine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Asparagine+Ornithine/Serine', 'Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Asparagine+Ornithine/Serine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53396-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53396-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53396-8', 'Asparagine+Ornithine/Phenylalanine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Asparagine+Ornithine/Phenylalanine', 'Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Asparagine+Ornithine/Phenylalanine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53397-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53397-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53397-6', 'Methionine/Alloisoleucine+Isoleucine+Leucine+Hydroxyproline [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Methionine/Alloisoleucine+Isoleucine+Leucine+Hydroxyproline', 'Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Methionine/Alloisoleucine+Isoleucine+Leucine+Hydroxyproline', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53398-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53398-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53398-4', 'Arginine/Phenylalanine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Arginine/Phenylalanine', 'Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Arginine/Phenylalanine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53399-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53399-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53399-2', 'Citrulline/Tyrosine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Citrulline/Tyrosine', 'Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Citrulline/Tyrosine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53606-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53606-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53606-0', 'Neisseria meningitidis DNA [Presence] in Blood by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria meningitidis darah (Real time PCR)', 'Permintaan & Hasil', 'Darah', 'Ordinal', NULL, 'PCR', 'Neisseria meningitidis DNA', 'PrThr', 'Pt', 'Bld', 'Ord', 'Probe.amp.tar', NULL, '2.26', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53608-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53608-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53608-6', 'Rickettsia sp DNA [Presence] in Blood by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Rickettsia sp (PCR)', 'Permintaan & Hasil', 'Darah', 'Ordinal', NULL, 'PCR', 'Rickettsia sp DNA', 'PrThr', 'Pt', 'Bld', 'Ord', 'Probe.amp.tar', NULL, '2.26', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53716-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53716-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53716-7', 'levoFLOXacin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'levoFLOXacin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'levoFLOXacin', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.26', '2.26', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 53917-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '53917-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '53917-1', 'Streptococcus pneumoniae DNA [Presence] in Blood by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Streptococcus pneumoniae darah (Real time PCR)', 'Permintaan & Hasil', 'Darah', 'Ordinal', NULL, 'PCR', 'Streptococcus pneumoniae DNA', 'PrThr', 'Pt', 'Bld', 'Ord', 'Probe.amp.tar', NULL, '2.26', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 54091-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '54091-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '54091-4', 'Rubella virus RNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Rubella virus lain-lain (Real time PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Rubella virus RNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '2.26', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 54092-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '54092-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '54092-2', 'Citrulline/Arginine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Citrulline/Arginine', 'Hasil', 'Dried Blood Spot', 'Quantitative', '{Ratio}', NULL, 'Citrulline/Arginine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{Ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 54163-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '54163-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '54163-1', 'Cytomegalovirus DNA [#/volume] (viral load) in Urine by Probe and target amplification method detection limit = 200 copies/ml', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV urin viral load (PCR)', 'Permintaan & Hasil', 'Urine', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'Urine', 'Qn', 'Probe.amp.tar detection limit = 200 copies/mL', '{copies}/mL', '2.27', '2.7', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 55156-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '55156-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '55156-4', 'Minocycline [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Minocycline (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Minocycline', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.27', '2.27', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 55158-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '55158-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '55158-0', 'Tigecycline [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Tigecycline (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Tigecycline', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.27', '2.27', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 56984-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '56984-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '56984-8', 'Taenia solium larva Ab [Presence] in Serum by Immunoassay', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Identifikasi sistiserkosis', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, 'IA', 'Taenia solium larva Ab', 'PrThr', 'Pt', 'Ser', 'Ord', 'IA', NULL, 'Both', '2.29', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 57180-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '57180-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '57180-2', 'Neisseria gonorrhoeae DNA [Presence] in Nasopharynx by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae nasofaring (Real time PCR)', 'Permintaan & Hasil', 'Nasofaring', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'Nph', 'Ord', 'Probe.amp.tar', NULL, '2.29', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 60274-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '60274-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '60274-8', 'Rubella virus RNA [Presence] in Serum or Plasma by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Rubella virus serum/ plasma (Real time PCR)', 'Permintaan & Hasil', 'Serum/plasma', 'Ordinal', NULL, 'PCR', 'Rubella virus RNA', 'PrThr', 'Pt', 'Ser/Plas', 'Ord', 'Probe.amp.tar', NULL, '2.34', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 61370-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '61370-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '61370-3', 'Salmonella enterica DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Salmonella enterica ss enterica (Real time PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Salmonella enterica DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '2.34', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 67561-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '67561-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '67561-1', 'Corynebacterium diphtheriae DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Cornybacterium Diphtheriae (Real time PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Corynebacterium diphtheriae DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '2.38', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 68937-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '68937-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '68937-2', 'Acetylcholine receptor Ab [Moles/volume] in Serum by Immunoassay', 'http://loinc.org', 'Imunoserologi', 'Anti Reseptor Asetilkolin (AChR)', 'Permintaan & Hasil', 'Serum', 'Quantitative', 'nmol/L', NULL, 'Acetylcholine receptor Ab', 'SCnc', 'Pt', 'Ser', 'Qn', 'IA', NULL, '1.2', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 70292-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '70292-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '70292-8', 'Blastocystis hominis DNA [Presence] in Stool by NAA with probe detection', 'http://loinc.org', 'Tes Molekuler Parasit', 'PCR Blastocystis', 'Permintaan & Hasil', 'Feses', 'Ord', NULL, 'Probe.amp.tar', 'Blastocystis hominis DNA', 'PrThr', 'Pt', 'Stool', 'Ord', 'Probe.amp.tar', NULL, 'Both', '2.4', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 72493-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '72493-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '72493-0', 'Cytomegalovirus DNA [Units/volume] (viral load) in Serum or Plasma by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV serum/plasma viral load (PCR)', 'Permintaan & Hasil', 'Serum/Plasma', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'ACnc', 'Pt', 'Ser/Plas', 'Qn', 'Probe.amp.tar', '[IU]/mL', '2.42', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 72828-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '72828-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '72828-7', 'Chlamydia trachomatis and Neisseria gonorrhoeae DNA panel - Specimen', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM CT/ NG spesimen', 'Permintaan', 'Spesimen', '-', NULL, NULL, 'Chlamydia trachomatis & Neisseria gonorrhoeae DNA panel', '-', 'Pt', 'XXX', '-', NULL, NULL, '2.42', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 75214-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '75214-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '75214-7', 'Arginine/Ornithine [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Arginine/Ornithine', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', '{ratio}', NULL, 'Arginine/Ornithine', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 75215-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '75215-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '75215-4', 'Ornithine/Citrulline [Molar ratio] in DBS', 'http://loinc.org', 'Immunologi', 'Rasio Ornithine/Citrulline', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', '{ratio}', NULL, 'Ornithine/Citrulline', 'SRto', 'Pt', 'Bld.dot', 'Qn', NULL, '{ratio}', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 76687-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '76687-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '76687-3', 'Mycobacterium sp identified in Bronchoalveolar lavage by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA BAL', 'Permintaan & Hasil', 'BAL', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'BAL', 'Nom', 'Organism specific culture', NULL, '2.52', '2.52', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 78519-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '78519-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '78519-6', 'Platelet aggregation ADP induced in Platelet rich plasma --2 umol/L', 'http://loinc.org', 'Hemostasis', 'Agregasi + 2uM ADP', 'Permintaan & Hasil', 'PRP', 'Quantitative', '%', NULL, 'Platelet aggregation.adenosine diphosphate induced^2 umol/L', 'RelACnc', 'Pt', 'PRP', 'Qn', 'COAG', '%', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 81316-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '81316-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '81316-2', 'Trichomonas vaginalis [Presence] in Urine sediment by Organism specific culture', 'http://loinc.org', 'Kultur Parasit', 'Kultur Trichomonas', 'Permintaan & Hasil', 'Sedimen urine', 'Ordinal', NULL, 'Organism specific culture', 'Trichomonas vaginalis', 'PrThr', 'Pt', 'Urine sed', 'Ord', 'Organism specific culture', NULL, 'Both', '2.56', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 81652-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '81652-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '81652-0', 'HIV 2 RNA [Log #/volume] (viral load) in Serum or Plasma by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'HIV-2 RNA (Viral load)', 'Permintaan & Hasil', 'Serum/plasma', 'Quantitative', '{Log_copies}/mL', 'PCR', 'HIV 2 RNA', 'LnCnc', 'Pt', 'Ser/Plas', 'Qn', 'Probe.amp.tar', '{Log_copies}/mL', '2.56', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 83065-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '83065-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '83065-3', 'Cytomegalovirus DNA [Presence] in Saliva (oral fluid) by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV saliva kualitatif  (PCR)', 'Permintaan & Hasil', 'Saliva', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'Saliva', 'Ord', 'Probe.amp.tar', NULL, '2.58', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 86589-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '86589-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '86589-9', 'Rubella virus RNA [Presence] in Urine by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Rubella virus urin (Real time PCR)', 'Permintaan & Hasil', 'Urine', 'Ordinal', NULL, 'PCR', 'Rubella virus RNA', 'PrThr', 'Pt', 'Urine', 'Ord', 'Probe.amp.tar', NULL, '2.61', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 86620-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '86620-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '86620-2', 'Methicillin resistance mecA+mecC genes [Presence] in Nose by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM MRSA NXG Hidung', 'Permintaan & Hasil', 'Hidung', 'Ordinal', NULL, NULL, 'Bacterial methicillin resistance mecA+mecC genes', 'PrThr', 'Pt', 'Nose', 'Ord', 'Probe.amp.tar', NULL, '2.61', '2.64', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 86622-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '86622-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '86622-8', 'MRSA SCCmec and mecA+mecC genes panel - Nose', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM MRSA NXG Hidung', 'Permintaan', 'Hidung', '-', NULL, NULL, 'Staphylococcus aureus methicillin resistance SCCmec & mecA+mecC genes panel', '-', 'Pt', 'Nose', '-', NULL, NULL, '2.61', '2.65', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 87991-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '87991-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '87991-6', 'Acanthamoeba sp identified in Contact lens by Organism specific culture', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan langsung Acanthamoeba dari cairan soft lens', 'Permintaan & Hasil', 'Contact lens', 'Nominal', NULL, 'Organism specific culture', 'Acanthamoeba sp identified', 'Prid', 'Pt', 'Contact lens', 'Nom', 'Organism specific culture', NULL, 'Both', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 87995-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '87995-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '87995-7', 'Strongyloides sp identified in Stool by Organism specific culture', 'http://loinc.org', 'Kultur Parasit', 'Kultur feses 3 x untuk identifikasi strongyloides', 'Permintaan & Hasil', 'Feses', 'Nominal', NULL, 'Organism specific culture', 'Strongyloides sp identified', 'Prid', 'Pt', 'Stool', 'Nom', 'Organism specific culture', NULL, 'Both', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88130-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88130-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88130-0', 'Cytomegalovirus DNA [#/volume] (viral load) in Ocular fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV cairan mata viral load (PCR)', 'Permintaan & Hasil', 'Cairan mata', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'Ocular fld', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.63', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88131-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88131-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88131-8', 'Cytomegalovirus DNA [Presence] in Ocular fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV cairan mata kualitatif  (PCR)', 'Permintaan & Hasil', 'Cairan mata', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'Ocular fld', 'Ord', 'Probe.amp.tar', NULL, '2.63', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88163-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88163-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88163-1', 'Acanthamoeba sp DNA [Presence] in Cornea or Conjunctiva by NAA with probe detection', 'http://loinc.org', 'Tes Molekuler Parasit', 'PCR Acanthamoeba', 'Permintaan & Hasil', 'Cornea/Conjunctiva', 'Ord', NULL, 'Probe.amp.tar', 'Acanthamoeba sp DNA', 'PrThr', 'Pt', 'Cornea/Conjunctiva', 'Ord', 'Probe.amp.tar', NULL, 'Both', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88167-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88167-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88167-2', 'Mycobacterium sp identified in Cornea or Conjunctiva by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA kornea atau konjungtiva', 'Permintaan & Hasil', 'Kornea/konjungtiva', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Cornea/Conjunctiva', 'Nom', 'Organism specific culture', NULL, '2.63', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88224-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88224-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88224-1', 'Neisseria gonorrhoeae DNA [Presence] in Anorectal by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae anorektal (Real time PCR)', 'Permintaan & Hasil', 'Anorektal', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'Anorectal', 'Ord', 'Probe.amp.tar', NULL, '2.63', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88225-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88225-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88225-8', 'Neisseria gonorrhoeae DNA [Presence] in Throat by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae tenggorokan  (Real time PCR)', 'Permintaan & Hasil', 'Tenggorokan', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'Thrt', 'Ord', 'Probe.amp.tar', NULL, '2.63', '2.63', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88535-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88535-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88535-0', 'Cytomegalovirus DNA [Presence] in DBS by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV DBS kualitatif (PCR)', 'Permintaan & Hasil', 'Bld.dot', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'Bld.dot', 'Ord', 'Probe.amp.tar', NULL, '2.64', '2.64', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88545-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88545-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88545-9', 'Cytomegalovirus DNA [#/volume] (viral load) in DBS by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV DBS viral load (PCR)', 'Permintaan & Hasil', 'Bld.dot', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'Bld.dot', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.64', '2.64', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88558-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88558-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88558-2', 'Cytomegalovirus DNA [Presence] in Lower respiratory specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV saluran pernafasan bawah kualitatif (PCR)', 'Permintaan & Hasil', 'Saluran pernafasan bawah', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'Respiratory.lower', 'Ord', 'Probe.amp.tar', NULL, '2.64', '2.64', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88567-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88567-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88567-3', 'Cytomegalovirus DNA [Presence] in Bone marrow by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV sumsum tulang kualitatif (PCR)', 'Permintaan & Hasil', 'Sumsum tulang', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'Bone mar', 'Ord', 'Probe.amp.tar', NULL, '2.64', '2.65', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88704-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88704-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88704-2', 'Bedaquiline [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Bedaquiline (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, 'Method for Slow-growing mycobacteria', 'Bedaquiline', 'Susc', 'Pt', 'Isolate', 'OrdQn', 'Method for Slow-growing mycobacteria', NULL, '2.64', '2.64', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88914-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88914-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88914-7', 'Acanthamoeba sp DNA [Presence] in Tissue by NAA with probe detection', 'http://loinc.org', 'Tes Molekuler Parasit', 'PCR Acanthamoeba', 'Permintaan & Hasil', 'Jaringan', 'Ord', NULL, 'Probe.amp.tar', 'Acanthamoeba sp DNA', 'PrThr', 'Pt', 'Tiss', 'Ord', 'Probe.amp.tar', NULL, 'Both', '2.64', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 88928-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '88928-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '88928-7', 'Cryptosporidium sp DNA [Presence] in Stool by NAA with probe detection', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Feses parasit opportunistik : Cryptosporodium', 'Permintaan & Hasil', 'Feses', 'Ordinal', NULL, 'Probe.amp.tar', 'Cryptosporidium sp DNA', 'PrThr', 'Pt', 'Stool', 'Ord', 'Probe.amp.tar', NULL, 'Both', '2.64', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89480-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89480-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89480-8', 'Azithromycin [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Azithromycin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Azithromycin', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89481-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89481-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89481-6', 'Gentamicin [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Gentamicin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Gentamicin', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89482-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89482-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89482-4', 'Kanamycin [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Kanamycin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Kanamycin', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89483-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89483-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89483-2', 'Capreomycin [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Capreomycin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Capreomycin', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89484-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89484-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89484-0', 'Amikacin [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Amikacin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Amikacin', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89485-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89485-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89485-7', 'Clarithromycin [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Clarithromycin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Clarithromycin', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89486-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89486-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89486-5', 'Mycobacterial susceptibility panel Qualitative by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Uji resistansi M. tuberculosis (genotype method)', 'Permintaan', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Mycobacterial susceptibility panel', '-', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89487-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89487-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89487-3', 'Fluoroquinolone [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Fluoroquinolone (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Fluoroquinolone', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89488-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89488-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89488-1', 'Isoniazid [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Isoniazid (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Isoniazid', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89489-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89489-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89489-9', 'rifAMPin [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'rifAMPin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'rifAMPin', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89490-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89490-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89490-7', 'Aminoglycoside [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Aminoglycoside (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Aminoglycoside', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89491-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89491-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89491-5', 'Ethambutol [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ethambutol (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Ethambutol', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.64', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89636-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89636-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89636-5', 'Mycobacterium sp identified in Lower respiratory specimen by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA saluran napas bawah', 'Permintaan & Hasil', 'Saluran nafas bawah', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Respiratory.lower', 'Nom', 'Organism specific culture', NULL, '2.65', '2.65', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 89637-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '89637-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '89637-3', 'Mycobacterium sp identified in Implanted device by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA alat implant', 'Permintaan & Hasil', 'Alat implan', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Implanted device', 'Nom', 'Organism specific culture', NULL, '2.65', '2.65', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 90284-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '90284-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '90284-1', 'Mycobacterium sp identified in Bile fluid by Organism specific culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Biakan BTA cairan empedu', 'Permintaan & Hasil', 'Cairam empedu', 'Nominal', NULL, 'Kultur', 'Mycobacterium sp identified', 'Prid', 'Pt', 'Bil fld', 'Nom', 'Organism specific culture', NULL, '2.65', '2.65', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 90285-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '90285-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '90285-8', 'Trichomonas vaginalis [Presence] in Vaginal fluid by Organism specific culture', 'http://loinc.org', 'Kultur Parasit', 'Kultur Trichomonas', 'Permintaan & Hasil', 'Vagina', 'Ordinal', NULL, 'Organism specific culture', 'Trichomonas vaginalis', 'PrThr', 'Pt', 'Vag', 'Ord', 'Organism specific culture', NULL, 'Both', '2.65', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 90286-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '90286-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '90286-6', 'Trichomonas vaginalis [Presence] in Vaginal fluid by Light microscopy', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan Trichomonas vaginalis', 'Permintaan & Hasil', 'Vagina', 'Ordinal', NULL, 'Microscopy.light', 'Trichomonas vaginalis', 'PrThr', 'Pt', 'Vag', 'Ord', 'Microscopy.light', NULL, 'Both', '2.65', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 90299-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '90299-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '90299-9', 'Giardia sp DNA [Presence] in Stool by NAA with probe detection', 'http://loinc.org', 'Tes Molekuler Parasit', 'PCR Giardia', 'Permintaan & Hasil', 'Feses', 'Ord', NULL, 'Probe.amp.tar', 'Giardia sp DNA', 'PrThr', 'Pt', 'Stool', 'Ord', 'Probe.amp.tar', NULL, 'Both', '2.65', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 91060-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '91060-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '91060-4', 'Helicobacter pylori DNA [Presence] in Tissue by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Helicobacter pylori jaringan (Real time PCR)', 'Permintaan & Hasil', 'Jaringan', 'Ordinal', NULL, 'PCR', 'Helicobacter pylori DNA', 'PrThr', 'Pt', 'Tiss', 'Ord', 'Probe.amp.tar', NULL, '2.65', '2.65', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 91061-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '91061-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '91061-2', 'Helicobacter pylori DNA [Presence] in Stool by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Helicobacter pylori feses (Real time PCR)', 'Permintaan & Hasil', 'Feses', 'Ordinal', NULL, 'PCR', 'Helicobacter pylori DNA', 'PrThr', 'Pt', 'Stool', 'Ord', 'Probe.amp.tar', NULL, '2.65', '2.65', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 91790-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '91790-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '91790-6', 'Trichomonas vaginalis [Presence] in Genital specimen by Organism specific culture', 'http://loinc.org', 'Kultur Parasit', 'Kultur Trichomonas', 'Permintaan & Hasil', 'Genital', 'Ordinal', NULL, 'Organism specific culture', 'Trichomonas vaginalis', 'PrThr', 'Pt', 'Genital', 'Ord', 'Organism specific culture', NULL, 'Both', '2.66', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 91792-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '91792-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '91792-2', 'Rubella virus RNA [Presence] in Upper respiratory specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Rubella virus saluran pernafasan atas (Real time PCR)', 'Permintaan & Hasil', 'Saluran pernafasan atas', 'Ordinal', NULL, 'PCR', 'Rubella virus RNA', 'PrThr', 'Pt', 'Respiratory.upper', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.68', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 91803-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '91803-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '91803-7', 'Neisseria meningitidis DNA [Presence] in Upper respiratory specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria meningitidis saluran pernafasan atas (Real time PCR)', 'Permintaan & Hasil', 'Saluran pernafasan atas', 'Ordinal', NULL, 'PCR', 'Neisseria meningitidis DNA', 'PrThr', 'Pt', 'Respiratory.upper', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.68', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 91805-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '91805-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '91805-2', 'Mycobacterium leprae DNA [Presence] in Upper respiratory specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'M. leprae (Real time PCR)', 'Permintaan & Hasil', 'Saluran pernafasan', 'Ordinal', NULL, 'PCR', 'Mycobacterium leprae DNA', 'PrThr', 'Pt', 'Respiratory.upper', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.68', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 91815-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '91815-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '91815-1', 'Bordetella pertussis DNA [Presence] in Upper respiratory specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Bordetella pertussis saluran pernafasan atas (Real time PCR)', 'Permintaan & Hasil', 'Respiratory.upper', 'Ordinal', NULL, 'PCR', 'Bordetella pertussis DNA', 'PrThr', 'Pt', 'Respiratory.upper', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 91823-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '91823-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '91823-5', 'Rubella virus RNA [Presence] in Lower respiratory specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Rubella virus saluran pernafasan bawah  (Real time PCR)', 'Permintaan & Hasil', 'Saluran pernafasan bawah', 'Ordinal', NULL, 'PCR', 'Rubella virus RNA', 'PrThr', 'Pt', 'Respiratory.lower', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.66', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 91869-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '91869-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '91869-8', 'Bordetella pertussis DNA [Presence] in Throat by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Bordetella pertussis tenggorokan (Real time PCR)', 'Permintaan & Hasil', 'Thrt', 'Ordinal', NULL, 'PCR', 'Bordetella pertussis DNA', 'PrThr', 'Pt', 'Thrt', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.66', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 92125-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '92125-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '92125-4', 'Streptococcus pneumoniae DNA [Presence] in Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Streptococcus pneumoniae spesimen saluran nafas (Real time PCR)', 'Permintaan & Hasil', 'Saluran pernasafan', 'Ordinal', NULL, 'PCR', 'Streptococcus pneumoniae DNA', 'PrThr', 'Pt', 'Respiratory System Specimen', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 92128-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '92128-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '92128-8', 'Bordetella pertussis DNA [Presence] in Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Bordetella pertussis saluran pernafasan (Real time PCR)', 'Permintaan & Hasil', 'Respiratory System Specimen', 'Ordinal', NULL, 'PCR', 'Bordetella pertussis DNA', 'PrThr', 'Pt', 'Respiratory System Specimen', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 92131-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '92131-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '92131-2', 'Respiratory syncytial virus RNA [Presence] in Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Respiratory syncytial virus RNA (PCR)', 'Permintaan & Hasil', 'Respiratory System Specimen', 'Ordinal', NULL, 'PCR', 'Respiratory syncytial virus RNA', 'PrThr', 'Pt', 'Respiratory System Specimen', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 92141-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '92141-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '92141-1', 'Influenza virus B RNA [Presence] in Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Influenza virus B RNA (PCR)', 'Permintaan & Hasil', 'Spesimen saluran pernafasan', 'Ordinal', NULL, 'PCR', 'Influenza virus B RNA', 'PrThr', 'Pt', 'Respiratory System Specimen', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 92142-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '92142-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '92142-9', 'Influenza virus A RNA [Presence] in Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Influenza virus A RNA (PCR)', 'Permintaan & Hasil', 'Spesimen saluran pernafasan', 'Ordinal', NULL, 'PCR', 'Influenza virus A RNA', 'PrThr', 'Pt', 'Respiratory System Specimen', 'Ord', 'Probe.amp.tar', NULL, '2.66', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 93388-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '93388-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '93388-7', 'Neisseria meningitidis DNA [Presence] by NAA with probe detection in Positive blood culture', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria meningitidis kultur darah positif (Real time PCR)', 'Permintaan & Hasil', 'Bld.pos growth', 'Ordinal', NULL, 'PCR', 'Neisseria meningitidis DNA', 'PrThr', 'Pt', 'Bld.pos growth', 'Ord', 'Probe.amp.tar', NULL, '2.67', '2.67', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 93488-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '93488-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '93488-5', 'Guanidinoacetate [Moles/volume] in DBS', 'http://loinc.org', 'Immunologi', 'Guanidinoacetate', 'Permintaan & Hasil', 'Dried Blood Spot', 'Quantitative', 'umol/L', NULL, 'Guanidinoacetate', 'SCnc', 'Pt', 'Bld.dot', 'Qn', NULL, 'umol/L', '1.0', '1.2', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 94053-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '94053-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '94053-6', 'Mycobacterium tuberculosis complex resistance panel by Molecular genetics method', 'http://loinc.org', 'Mikrobiologi Klinik', 'M. tuberculosis deteksi MDRO (OAT) (Real time PCR)', 'Permintaan', 'Isolat/spesimen', NULL, NULL, 'Molgen', 'Mycobacterium tuberculosis complex resistance panel', '-', 'Pt', 'Isolate/Specimen', '-', 'Molgen', NULL, '2.67', '2.7', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 94365-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '94365-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '94365-4', 'Bordetella pertussis DNA [Presence] in Lower respiratory specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Bordetella pertussis saluran pernasafan bawah (Real time PCR)', 'Permintaan & Hasil', 'Respiratory.lower', 'Ordinal', NULL, 'PCR', 'Bordetella pertussis DNA', 'PrThr', 'Pt', 'Respiratory.lower', 'Ord', 'Probe.amp.tar', NULL, '2.68', '2.68', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 94367-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '94367-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '94367-0', 'Streptococcus pneumoniae DNA [Presence] in Lower respiratory specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Streptococcus pneumoniae spesimen saluran nafas bawah (Real time PCR)', 'Permintaan & Hasil', 'Saluran pernafasan bawah', 'Ordinal', NULL, 'PCR', 'Streptococcus pneumoniae DNA', 'PrThr', 'Pt', 'Respiratory.lower', 'Ord', 'Probe.amp.tar', NULL, '2.68', '2.68', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 94502-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '94502-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '94502-2', 'SARS-related coronavirus RNA [Presence] in Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'SARS-related coronavirus RNA', 'Permintaan & Hasil', 'Spesimen saluran pernafasan', 'Ordinal', NULL, NULL, 'SARS-related coronavirus RNA', 'PrThr', 'Pt', 'Respiratory System Specimen', 'Ord', 'Probe.amp.tar', NULL, '2.68', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 94512-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '94512-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '94512-1', 'Staphylococcus aureus and Methicillin Resistant Staphylococcus aureus identified in Isolate or Specimen by Molecular genetics method', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM MRSA/SA SSTI', 'Permintaan & Hasil', 'Isolat/spesimen', 'Nominal', NULL, NULL, 'Staphylococcus aureus & Staphylococcus aureus.methicillin resistant identified', 'Prid', 'Pt', 'Isolate/Specimen', 'Nom', 'Molgen', NULL, '2.68', '2.7', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 94758-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '94758-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '94758-0', 'SARS-related coronavirus E gene [Presence] in Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'SARS-related coronavirus E gene', 'Hasil', 'Spesimen saluran pernafasan', 'Ordinal', NULL, NULL, 'SARS-related coronavirus E gene', 'PrThr', 'Pt', 'Respiratory System Specimen', 'Ord', 'Probe.amp.tar', NULL, '2.68', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 95521-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '95521-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '95521-1', 'SARS-CoV-2 (COVID-19) N gene [#/volume] (viral load) in Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'SARS-CoV-2 (COVID-19) N gene (viral load)', 'Permintaan & Hasil', 'Spesimen saluran pernafasan', 'Quantitative', '{copies}/mL', NULL, 'SARS coronavirus 2 N gene', 'NCnc', 'Pt', 'Respiratory System Specimen', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.69', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 95522-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '95522-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '95522-9', 'SARS-CoV-2 (COVID-19) N gene [Log #/volume] (viral load) in Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'SARS-CoV-2 (COVID-19) N gene (viral load)', 'Hasil', 'Spesimen saluran pernafasan', 'Quantitative', '{Log_copies}/mL', NULL, 'SARS coronavirus 2 N gene', 'LnCnc', 'Pt', 'Respiratory System Specimen', 'Qn', 'Probe.amp.tar', '{Log_copies}/mL', '2.69', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 95809-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '95809-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '95809-0', 'Carbapenem resistance genes [Presence] by Molecular method', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM Carba R', 'Permintaan & Hasil', 'Isolat/spesimen', 'Ordinal', NULL, 'Molekular', 'Carbapenem resistance genes', 'PrThr', 'Pt', 'Isolate/Specimen', 'Ord', 'Molgen', NULL, '2.69', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 95941-1
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '95941-1';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '95941-1', 'Influenza virus A and B and SARS-CoV-2 (COVID-19) and Respiratory syncytial virus RNA panel - Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM COV-2/FLU/RSV Plus', 'Permintaan', 'Spesimen saluran pernafasan', '-', NULL, 'PCR', 'Influenza virus A & Influenza virus B & SARS coronavirus 2 & Respiratory syncytial virus RNA panel', '-', 'Pt', 'Respiratory System Specimen', '-', 'Probe.amp.tar', NULL, '2.69', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 96094-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '96094-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '96094-8', 'SARS-CoV-2 (COVID-19) and SARS-related CoV RNA panel - Respiratory system specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'TCM SARS-COV-2', 'Permintaan', 'Spesimen saluran pernafasan', '-', NULL, NULL, 'SARS coronavirus 2 & SARS-related coronavirus RNA panel', '-', 'Pt', 'Respiratory System Specimen', '-', 'Probe.amp.tar', NULL, '2.69', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 96107-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '96107-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '96107-8', 'Bedaquiline [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Bedaquiline (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Bedaquiline', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.69', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 96108-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '96108-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '96108-6', 'Clofazimine [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Clofazimine (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Clofazimine', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.69', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 96109-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '96109-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '96109-4', 'Delamanid [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Delamanid (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Delamanid', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.69', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 96110-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '96110-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '96110-2', 'Ethionamide [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Ethionamide (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Ethionamide', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.69', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 96111-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '96111-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '96111-0', 'Linezolid [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Linezolid (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Linezolid', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.69', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 96112-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '96112-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '96112-8', 'Moxifloxacin [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Moxifloxacin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Moxifloxacin', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.69', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 96113-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '96113-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '96113-6', 'Rifabutin [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Rifabutin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Rifabutin', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.69', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 96114-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '96114-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '96114-4', 'Streptomycin [Susceptibility] by Genotype method', 'http://loinc.org', 'Mikrobiologi Klinik', 'Streptomycin (Uji resistansi)', 'Permintaan & Hasil', 'Isolat', 'Ordinal', 'Genotyping', NULL, 'Streptomycin', 'Susc', 'Pt', 'Isolate', 'Ord', 'Genotyping', NULL, '2.69', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 96599-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '96599-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '96599-6', 'Neisseria gonorrhoeae DNA [Presence] in Cervix by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria gonorrhoeae serviks (Real time PCR)', 'Permintaan & Hasil', 'Serviks', 'Ordinal', NULL, 'PCR', 'Neisseria gonorrhoeae DNA', 'PrThr', 'Pt', 'Cvx', 'Ord', 'Probe.amp.tar', NULL, '2.69', '2.69', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 98081-3
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '98081-3';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '98081-3', 'Cytomegalovirus DNA [#/volume] (viral load) in Saliva (oral fluid) by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV saliva viral load (PCR)', 'Permintaan & Hasil', 'Saliva', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'NCnc', 'Pt', 'Saliva', 'Qn', 'Probe.amp.tar', '{copies}/mL', '2.71', '2.71', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 99011-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '99011-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '99011-9', 'Leptospira sp Ab panel - Serum by Agglutination', 'http://loinc.org', 'Mikrobiologi Klinik', 'Leptospira MAT', 'Permintaan', 'Serum', '-', NULL, 'Agglutination', 'Leptospira sp Ab panel', '-', 'Pt', 'Ser', '-', 'Aggl', NULL, '2.72', '2.72', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 99084-6
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '99084-6';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '99084-6', 'Aspergillus sp Ag [Units/volume] in Body fluid by Immunoassay', 'http://loinc.org', 'Imunoassay Jamur', 'Serologi antigen aspergillus', 'Permintaan & Hasil', 'Cairan tubuh', 'Qn', '{Index_val}', 'IA', 'Aspergillus sp Ag', 'ACnc', 'Pt', 'Body fld', 'Qn', 'IA', '{Index_val}', 'Both', '2.72', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 99092-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '99092-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '99092-9', 'Neisseria meningitidis DNA [Presence] in Cerebral spinal fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Neisseria meningitidis cairan otak (Real time PCR)', 'Permintaan & Hasil', 'Cairan otak', 'Ordinal', NULL, 'PCR', 'Neisseria meningitidis DNA', 'PrThr', 'Pt', 'CSF', 'Ord', 'Probe.amp.tar', NULL, '2.72', '2.72', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 99094-5
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '99094-5';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '99094-5', 'Streptococcus pneumoniae DNA [Presence] in Cerebral spinal fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Streptococcus pneumoniae cairan otak (Real time PCR)', 'Permintaan & Hasil', 'Cairan otak', 'Ordinal', NULL, 'PCR', 'Streptococcus pneumoniae DNA', 'PrThr', 'Pt', 'CSF', 'Ord', 'Probe.amp.tar', NULL, '2.72', '2.72', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 100106-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '100106-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '100106-4', 'Filaria IgG Ab [Presence] in Serum by Immunoassay', 'http://loinc.org', 'Imunoassay Parasit', 'Serologi filaria (rapid test)', 'Hasil', 'Serum', 'Ordinal', NULL, 'IA', 'Filaria Ab.IgG', 'PrThr', 'Pt', 'Ser', 'Ord', 'IA', NULL, 'Observation', '2.72', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 100383-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '100383-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '100383-9', 'Monkeypox virus DNA [Presence] in Specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Monkeypox virus (PCR)', 'Permintaan & Hasil', 'Spesimen', 'Ordinal', NULL, 'PCR', 'Monkeypox virus DNA', 'PrThr', 'Pt', 'XXX', 'Ord', 'Probe.amp.tar', NULL, '2.73', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 100675-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '100675-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '100675-8', 'Cytomegalovirus DNA [Units/volume] (viral load) in Blood by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV darah viral load (PCR)', 'Permintaan & Hasil', 'Darah', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'ACnc', 'Pt', 'Bld', 'Qn', 'Probe.amp.tar', '[IU]/mL', '2.73', '2.73', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 101002-4
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '101002-4';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '101002-4', 'Monkeypox virus sequencing panel - Specimen by Sequencing', 'http://loinc.org', 'Mikrobiologi Klinik', 'Panel Monkeypox virus sequencing', 'Permintaan', 'Spesimen', '-', NULL, 'Sequencing', 'Monkeypox virus sequencing panel', '-', 'Pt', 'XXX', '-', 'Sequencing', NULL, '2.74', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 101003-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '101003-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '101003-2', 'Monkeypox virus clade [Type] in Specimen by Sequencing', 'http://loinc.org', 'Mikrobiologi Klinik', 'Monkeypox virus clade', 'Permintaan & Hasil', 'Serum', 'Nominal', NULL, 'Sequencing', 'Monkeypox virus clade', 'Type', 'Pt', 'XXX', 'Nom', 'Sequencing', NULL, '2.74', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 101004-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '101004-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '101004-0', 'Monkeypox virus lineage [Type] in Specimen by Sequencing', 'http://loinc.org', 'Mikrobiologi Klinik', 'Monkeypox virus lineage', 'Permintaan & Hasil', 'Spesimen', 'Nominal', NULL, 'Sequencing', 'Monkeypox virus lineage', 'Type', 'Pt', 'XXX', 'Nom', 'Sequencing', NULL, '2.74', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 101815-9
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '101815-9';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '101815-9', 'Cytomegalovirus DNA [Units/volume] (viral load) in Cerebral spinal fluid by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV cairan otak viral load (PCR)', 'Permintaan & Hasil', 'Cairan otak', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'ACnc', 'Pt', 'CSF', 'Qn', 'Probe.amp.tar', '[IU]/mL', '2.75', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 101816-7
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '101816-7';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '101816-7', 'Cytomegalovirus DNA [Units/volume] (viral load) in Urine by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV serum viral load (PCR)', 'Permintaan & Hasil', 'Urine', 'Quantitative', NULL, 'PCR', 'Cytomegalovirus DNA', 'ACnc', 'Pt', 'Urine', 'Qn', 'Probe.amp.tar', '[IU]/mL', '2.75', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 101947-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '101947-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '101947-0', 'Cytomegalovirus DNA [Presence] in Respiratory specimen by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV saluran pernafasan kualitatif  (PCR)', 'Permintaan & Hasil', 'Saluran pernafasan', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'Respiratory', 'Ord', 'Probe.amp.tar', NULL, '2.75', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 101948-8
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '101948-8';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '101948-8', 'Cytomegalovirus DNA [Presence] in Stool by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'CMV feses kualitatif (PCR)', 'Permintaan & Hasil', 'Feses', 'Ordinal', NULL, 'PCR', 'Cytomegalovirus DNA', 'PrThr', 'Pt', 'Stool', 'Ord', 'Probe.amp.tar', NULL, '2.75', '2.75', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 103629-2
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '103629-2';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '103629-2', 'Monkeypox virus IgG Ab [Titer] in Serum by Immunoassay', 'http://loinc.org', 'Mikrobiologi Klinik', 'IgG Anti Monkeypox', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', 'Immunoassay', 'Monkeypox virus Ab.IgG', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IA', '{titer}', '2.77', '2.77', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC 103630-0
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = '103630-0';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', '103630-0', 'Monkeypox virus IgM Ab [Titer] in Serum by Immunoassay', 'http://loinc.org', 'Mikrobiologi Klinik', 'IgM Anti Monkeypox', 'Permintaan & Hasil', 'Serum', 'Semi-quantitative', '{titer}', 'Immunoassay', 'Monkeypox virus Ab.IgM', 'Titr', 'Pt', 'Ser', 'SemiQn', 'IA', '{titer}', '2.77', '2.77', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC PR099400
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = 'PR099400';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', 'PR099400', 'Entamoeba histolytica Ab [Presence] in Empiema by Immunoassay', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pemeriksaan amoebiasis dari empiyema', 'Permintaan & Hasil', 'Serum', 'Ordinal', NULL, 'IA', 'Entamoeba histolytica Ab', 'PrThr', 'Pt', 'Ser', 'Ord', 'IA', NULL, 'Both', NULL, '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC PR099404
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = 'PR099404';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', 'PR099404', 'Microscopic Pneumocystis jiroveci [Presence] in sputum by giemsa stain', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pewarnaan PCP', 'Permintaan & Hasil', 'Spesimen', 'Ord', NULL, 'Calcofluor white preparation', 'Pneumocystis jiroveci', 'PrThr', 'Pt', 'XXX', 'Ord', 'Calcofluor white preparation', NULL, 'Both', '2.21', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC PR099405
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = 'PR099405';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', 'PR099405', 'MIcroscopic Pneumocystis jiroveci [Presence] in BAL specimen by giemsa stain', 'http://loinc.org', 'Pemeriksaan Mikroskopis', 'Pewarnaan PCP', 'Permintaan & Hasil', 'Respiratory.lower', 'Ord', NULL, 'Calcofluor white preparation', 'Pneumocystis jiroveci', 'PrThr', 'Pt', 'Respiratory.lower', 'Ord', 'Calcofluor white preparation', NULL, 'Both', '2.64', '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC TK099123
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = 'TK099123';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', 'TK099123', 'Chlamydia trachomatis DNA [Presence] in Urogenital by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Chlamydia trachomatis (PCR)', 'Permintaan & Hasil', 'Urogenital', 'Ordinal', NULL, 'PCR', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC TK099124
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = 'TK099124';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', 'TK099124', 'Chlamydia trachomatis DNA [Presence] in Urine by NAA with probe detection', 'http://loinc.org', 'Mikrobiologi Klinik', 'Chlamydia trachomatis (PCR)', 'Permintaan & Hasil', 'Urine', 'Ordinal', NULL, 'PCR', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC X099776
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = 'X099776';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', 'X099776', 'H High Dosage [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Isoniazid dosis tinggi (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC X099777
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = 'X099777';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', 'X099777', 'H - SLID - capreomycin [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'H - SLID - capreomycin (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC X099778
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = 'X099778';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', 'X099778', 'Moxifloxacin High Dosage [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Moxifloxacin dosis tinggi (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC X099779
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = 'X099779';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', 'X099779', 'Delamanid [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Delamanid (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    -- LOINC X099780
    SELECT COUNT(*) INTO v_count FROM SR01_SATUSEHAT_LOINC
    WHERE LOKASI_ID = '001' AND TRIM(LOINC_ID) = 'X099780';
    IF v_count = 0 THEN
        SELECT 'RS' || LPAD(COUNT(RS_ID) + 1, 5, '0') INTO v_next_id
        FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = '001';
        SELECT COUNT(*) INTO v_collision FROM SR01_SATUSEHAT_LOINC WHERE RS_ID = v_next_id;
        IF v_collision > 0 THEN
            RAISE_APPLICATION_ERROR(-20002, 'Benturan RS_ID dari trigger: ' || v_next_id);
        END IF;
        INSERT INTO SR01_SATUSEHAT_LOINC (
            LOKASI_ID, LOINC_ID, LONG_NAME, CODE_SYSTEM, KATEGORI, NAMA_PEMERIKSAAN_ID, JENIS, SPESIMEN, TYPE_RESULT, SATUAN, METHOD_ANALISIS, COMPONENT, PROPERTY, TIMING, SYSTEM, SCALE, METHOD, UNIT, VERSION_FIRST, VERSION_LAST, AKTIF, CREATED_BY, CREATED_DATE
        ) VALUES (
            '001', 'X099780', 'Bedaquiline [Susceptibility] by Method for Slow-growing mycobacteria', 'http://loinc.org', 'Mikrobiologi Klinik', 'Bedaquiline (Uji resistansi)', 'Hasil', 'Isolat', 'Ordinal Kuantitatif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', USER, SYSDATE
        );
        v_inserted := v_inserted + SQL%ROWCOUNT;
    ELSE
        v_skipped := v_skipped + 1;
    END IF;

    IF v_inserted + v_skipped <> 354 THEN
        RAISE_APPLICATION_ERROR(-20003, 'Jumlah item tidak sesuai 354.');
    END IF;
    DBMS_OUTPUT.PUT_LINE('Ditambahkan: ' || v_inserted || '; sudah tersedia/dilewati: ' || v_skipped);
    DBMS_OUTPUT.PUT_LINE('Tinjau hasil pada transaksi yang sama, lalu jalankan COMMIT atau ROLLBACK sendiri.');
EXCEPTION
    WHEN OTHERS THEN
        ROLLBACK TO before_loinc_354;
        RAISE;
END;
/

-- Setelah pemeriksaan berhasil, pilih salah satu secara manual:
-- COMMIT;
-- ROLLBACK;
SET DEFINE ON
