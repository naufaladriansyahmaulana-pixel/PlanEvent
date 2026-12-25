import React, { useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
  Modal,
  TextInput,
  ActivityIndicator,
} from 'react-native';
import { useRouter } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { CameraView, useCameraPermissions } from 'expo-camera';
import { Colors } from '../constants/Colors';
import { api } from '../services/api';

export default function ScannerScreen() {
  const router = useRouter();
  const [permission, requestPermission] = useCameraPermissions();
  const [scanned, setScanned] = useState(false);
  const [loading, setLoading] = useState(false);
  const [scanResult, setScanResult] = useState<{
    success: boolean;
    message: string;
    data?: any;
  } | null>(null);

  // Manual code input
  const [manualCode, setManualCode] = useState('');
  const [showManualModal, setShowManualModal] = useState(false);

  const handleVerifyPass = async (code: string) => {
    if (loading) return;
    setLoading(true);
    try {
      const res = await api.checkinPass(code.trim());
      setScanResult(res);
    } catch (e: any) {
      setScanResult({
        success: false,
        message: e?.message || 'Gagal memverifikasi tiket.',
      });
    } finally {
      setLoading(false);
    }
  };

  const handleBarcodeScanned = ({ data }: { data: string }) => {
    if (scanned || loading) return;
    setScanned(true);
    handleVerifyPass(data);
  };

  const resetScan = () => {
    setScanned(false);
    setScanResult(null);
  };

  return (
    <View style={styles.container}>
      {/* Top Floating Header */}
      <View style={styles.topHeader}>
        <TouchableOpacity style={styles.backButton} onPress={() => router.back()}>
          <Ionicons name="arrow-back" size={22} color="#FFFFFF" />
        </TouchableOpacity>
        <Text style={styles.headerTitle}>QR Scanner Gate</Text>
        <TouchableOpacity
          style={styles.keyboardButton}
          onPress={() => setShowManualModal(true)}
        >
          <Ionicons name="keypad-outline" size={22} color="#FFFFFF" />
        </TouchableOpacity>
      </View>

      {/* Camera View or Permission Prompt */}
      {!permission ? (
        <View style={styles.centerContainer}>
          <ActivityIndicator size="large" color="#FFFFFF" />
        </View>
      ) : !permission.granted ? (
        <View style={styles.permissionContainer}>
          <Ionicons name="camera-outline" size={60} color="#FFFFFF" />
          <Text style={styles.permissionTitle}>Izin Kamera Diperlukan</Text>
          <Text style={styles.permissionSub}>
            PlanEvent membutuhkan izin kamera untuk memindai QR code e-tiket peserta.
          </Text>
          <TouchableOpacity style={styles.permissionBtn} onPress={requestPermission}>
            <Text style={styles.permissionBtnText}>Berikan Izin Kamera</Text>
          </TouchableOpacity>
          <TouchableOpacity
            style={styles.manualFallbackBtn}
            onPress={() => setShowManualModal(true)}
          >
            <Text style={styles.manualFallbackText}>Gunakan Input Kode Manual</Text>
          </TouchableOpacity>
        </View>
      ) : (
        <View style={styles.cameraWrapper}>
          <CameraView
            style={StyleSheet.absoluteFill}
            facing="back"
            barcodeScannerSettings={{
              barcodeTypes: ['qr'],
            }}
            onBarcodeScanned={scanned ? undefined : handleBarcodeScanned}
          />

          {/* Scanner Overlay */}
          <View style={styles.overlay}>
            <View style={styles.overlayTop}>
              <Text style={styles.hintText}>Arahkan kotak ke QR Code e-tiket peserta</Text>
            </View>

            <View style={styles.reticleContainer}>
              <View style={styles.reticleBox}>
                {/* 4 corner markers */}
                <View style={[styles.corner, styles.cornerTL]} />
                <View style={[styles.corner, styles.cornerTR]} />
                <View style={[styles.corner, styles.cornerBL]} />
                <View style={[styles.corner, styles.cornerBR]} />

                {loading && (
                  <View style={styles.scanLoading}>
                    <ActivityIndicator size="large" color="#FFFFFF" />
                    <Text style={styles.scanLoadingText}>Memvalidasi...</Text>
                  </View>
                )}
              </View>
            </View>

            <View style={styles.overlayBottom}>
              <TouchableOpacity
                style={styles.quickCodeBtn}
                onPress={() => handleVerifyPass('PE-2026-LV-0089')}
              >
                <Ionicons name="flash-outline" size={16} color="#FFFFFF" />
                <Text style={styles.quickCodeText}>Uji Tiket Demo: PE-2026-LV-0089</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      )}

      {/* Manual Input Modal */}
      <Modal visible={showManualModal} transparent animationType="slide">
        <View style={styles.modalOverlay}>
          <View style={styles.modalCard}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Input Kode Pass Manual</Text>
              <TouchableOpacity onPress={() => setShowManualModal(false)}>
                <Ionicons name="close" size={22} color="#64748B" />
              </TouchableOpacity>
            </View>

            <Text style={styles.modalSubtitle}>
              Ketikkan kode pass tiket yang tertera di e-tiket peserta (contoh: PE-2026-LV-0089).
            </Text>

            <TextInput
              style={styles.modalInput}
              placeholder="PE-2026-XXXX-XXXX"
              placeholderTextColor="#94A3B8"
              value={manualCode}
              onChangeText={setManualCode}
              autoCapitalize="characters"
            />

            <TouchableOpacity
              style={styles.modalSubmitBtn}
              onPress={() => {
                setShowManualModal(false);
                handleVerifyPass(manualCode);
              }}
              disabled={!manualCode.trim()}
            >
              <Text style={styles.modalSubmitText}>Verifikasi Tiket Ini</Text>
            </TouchableOpacity>
          </View>
        </View>
      </Modal>

      {/* Scan Result Feedback Modal */}
      <Modal visible={!!scanResult} transparent animationType="fade">
        <View style={styles.resultOverlay}>
          <View style={styles.resultCard}>
            <View
              style={[
                styles.resultIconBg,
                scanResult?.success ? styles.iconSuccess : styles.iconError,
              ]}
            >
              <Ionicons
                name={scanResult?.success ? 'checkmark' : 'alert-circle'}
                size={42}
                color="#FFFFFF"
              />
            </View>

            <Text style={styles.resultTitle}>
              {scanResult?.success ? 'Check-in Berhasil!' : 'Verifikasi Gagal'}
            </Text>

            <Text style={styles.resultMessage}>{scanResult?.message}</Text>

            {scanResult?.data && (
              <View style={styles.attendeeDetails}>
                <View style={styles.detailRow}>
                  <Text style={styles.detailLabel}>NAMA</Text>
                  <Text style={styles.detailValue}>
                    {scanResult.data.attendee_name || 'Peserta Terdaftar'}
                  </Text>
                </View>
                <View style={styles.detailRow}>
                  <Text style={styles.detailLabel}>EVENT</Text>
                  <Text style={styles.detailValue}>
                    {scanResult.data.event_title || 'Seminar Web Development'}
                  </Text>
                </View>
                <View style={styles.detailRow}>
                  <Text style={styles.detailLabel}>KODE PASS</Text>
                  <Text style={styles.detailCode}>{scanResult.data.pass_code}</Text>
                </View>
              </View>
            )}

            <TouchableOpacity style={styles.nextScanBtn} onPress={resetScan}>
              <Text style={styles.nextScanText}>Scan Tiket Berikutnya</Text>
            </TouchableOpacity>

            <TouchableOpacity style={styles.closeResultBtn} onPress={() => router.back()}>
              <Text style={styles.closeResultText}>Kembali ke Dashboard</Text>
            </TouchableOpacity>
          </View>
        </View>
      </Modal>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#000000',
  },
  topHeader: {
    position: 'absolute',
    top: 50,
    left: 16,
    right: 16,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    zIndex: 20,
  },
  backButton: {
    width: 44,
    height: 44,
    borderRadius: 22,
    backgroundColor: 'rgba(15, 23, 42, 0.7)',
    alignItems: 'center',
    justifyContent: 'center',
  },
  headerTitle: {
    color: '#FFFFFF',
    fontSize: 17,
    fontWeight: '800',
  },
  keyboardButton: {
    width: 44,
    height: 44,
    borderRadius: 22,
    backgroundColor: 'rgba(15, 23, 42, 0.7)',
    alignItems: 'center',
    justifyContent: 'center',
  },
  centerContainer: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
  },
  permissionContainer: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    padding: 30,
    gap: 14,
  },
  permissionTitle: {
    fontSize: 20,
    fontWeight: '800',
    color: '#FFFFFF',
    textAlign: 'center',
  },
  permissionSub: {
    fontSize: 13,
    color: '#94A3B8',
    textAlign: 'center',
    lineHeight: 20,
  },
  permissionBtn: {
    backgroundColor: Colors.primary,
    paddingVertical: 14,
    paddingHorizontal: 28,
    borderRadius: 14,
    marginTop: 10,
  },
  permissionBtnText: {
    color: '#FFFFFF',
    fontSize: 14,
    fontWeight: '700',
  },
  manualFallbackBtn: {
    paddingVertical: 10,
  },
  manualFallbackText: {
    color: '#A5B4FC',
    fontSize: 13,
    fontWeight: '600',
  },
  cameraWrapper: {
    flex: 1,
  },
  overlay: {
    flex: 1,
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingVertical: 110,
  },
  overlayTop: {
    backgroundColor: 'rgba(15, 23, 42, 0.75)',
    paddingHorizontal: 18,
    paddingVertical: 8,
    borderRadius: 20,
  },
  hintText: {
    color: '#FFFFFF',
    fontSize: 12,
    fontWeight: '600',
  },
  reticleContainer: {
    alignItems: 'center',
    justifyContent: 'center',
  },
  reticleBox: {
    width: 260,
    height: 260,
    position: 'relative',
    alignItems: 'center',
    justifyContent: 'center',
  },
  corner: {
    position: 'absolute',
    width: 32,
    height: 32,
    borderColor: '#7C3AED',
  },
  cornerTL: {
    top: 0,
    left: 0,
    borderTopWidth: 4,
    borderLeftWidth: 4,
  },
  cornerTR: {
    top: 0,
    right: 0,
    borderTopWidth: 4,
    borderRightWidth: 4,
  },
  cornerBL: {
    bottom: 0,
    left: 0,
    borderBottomWidth: 4,
    borderLeftWidth: 4,
  },
  cornerBR: {
    bottom: 0,
    right: 0,
    borderBottomWidth: 4,
    borderRightWidth: 4,
  },
  scanLoading: {
    backgroundColor: 'rgba(15, 23, 42, 0.85)',
    padding: 20,
    borderRadius: 16,
    alignItems: 'center',
    gap: 10,
  },
  scanLoadingText: {
    color: '#FFFFFF',
    fontSize: 13,
    fontWeight: '700',
  },
  overlayBottom: {
    alignItems: 'center',
    gap: 12,
  },
  quickCodeBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: 'rgba(124, 58, 237, 0.85)',
    paddingHorizontal: 16,
    paddingVertical: 10,
    borderRadius: 24,
    gap: 8,
  },
  quickCodeText: {
    color: '#FFFFFF',
    fontSize: 12,
    fontWeight: '700',
  },
  modalOverlay: {
    flex: 1,
    backgroundColor: 'rgba(15, 23, 42, 0.7)',
    justifyContent: 'flex-end',
  },
  modalCard: {
    backgroundColor: '#FFFFFF',
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    padding: 24,
    paddingBottom: 40,
  },
  modalHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 8,
  },
  modalTitle: {
    fontSize: 18,
    fontWeight: '800',
    color: '#0F172A',
  },
  modalSubtitle: {
    fontSize: 12,
    color: '#64748B',
    lineHeight: 18,
    marginBottom: 16,
  },
  modalInput: {
    backgroundColor: '#F1F5F9',
    borderRadius: 14,
    paddingHorizontal: 16,
    paddingVertical: 14,
    fontSize: 16,
    fontWeight: '700',
    color: '#0F172A',
    letterSpacing: 1,
    marginBottom: 16,
  },
  modalSubmitBtn: {
    backgroundColor: Colors.primary,
    paddingVertical: 14,
    borderRadius: 14,
    alignItems: 'center',
  },
  modalSubmitText: {
    color: '#FFFFFF',
    fontSize: 14,
    fontWeight: '700',
  },
  resultOverlay: {
    flex: 1,
    backgroundColor: 'rgba(15, 23, 42, 0.75)',
    alignItems: 'center',
    justifyContent: 'center',
    padding: 24,
  },
  resultCard: {
    backgroundColor: '#FFFFFF',
    borderRadius: 24,
    padding: 24,
    width: '100%',
    maxWidth: 360,
    alignItems: 'center',
  },
  resultIconBg: {
    width: 72,
    height: 72,
    borderRadius: 36,
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 16,
  },
  iconSuccess: {
    backgroundColor: '#10B981',
  },
  iconError: {
    backgroundColor: '#EF4444',
  },
  resultTitle: {
    fontSize: 20,
    fontWeight: '800',
    color: '#0F172A',
    marginBottom: 6,
  },
  resultMessage: {
    fontSize: 13,
    color: '#64748B',
    textAlign: 'center',
    lineHeight: 18,
    marginBottom: 16,
  },
  attendeeDetails: {
    width: '100%',
    backgroundColor: '#F8FAFC',
    borderRadius: 14,
    padding: 14,
    marginBottom: 20,
    gap: 8,
  },
  detailRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
  },
  detailLabel: {
    fontSize: 10,
    fontWeight: '700',
    color: '#94A3B8',
  },
  detailValue: {
    fontSize: 12,
    fontWeight: '700',
    color: '#1E293B',
  },
  detailCode: {
    fontSize: 12,
    fontWeight: '800',
    fontFamily: 'monospace',
    color: Colors.primary,
  },
  nextScanBtn: {
    width: '100%',
    backgroundColor: Colors.primary,
    paddingVertical: 13,
    borderRadius: 14,
    alignItems: 'center',
    marginBottom: 10,
  },
  nextScanText: {
    color: '#FFFFFF',
    fontSize: 14,
    fontWeight: '700',
  },
  closeResultBtn: {
    paddingVertical: 8,
  },
  closeResultText: {
    color: '#64748B',
    fontSize: 13,
    fontWeight: '600',
  },
});

