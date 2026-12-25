import React from 'react';
import { View, Text, StyleSheet, Modal, TouchableOpacity, Share } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { Colors } from '../constants/Colors';
import { TicketPass } from '../services/api';

interface QRCodeModalProps {
  visible: boolean;
  ticket: TicketPass | null;
  onClose: () => void;
}

export function QRCodeModal({ visible, ticket, onClose }: QRCodeModalProps) {
  if (!ticket) return null;

  const isCheckedIn = ticket.checkin_status === 'checked_in';

  const handleShare = async () => {
    try {
      await Share.share({
        message: `Tiket PlanEvent untuk event: ${ticket.event.title}\nKode Pass: ${ticket.pass_code}\nAtas Nama: ${ticket.user.name}`,
        title: `E-Ticket PlanEvent - ${ticket.pass_code}`,
      });
    } catch (err) {
      console.log(err);
    }
  };

  // Generate a mock grid representation of QR code blocks
  const qrGrid = Array.from({ length: 8 }, (_, row) =>
    Array.from({ length: 8 }, (_, col) => {
      // Create recognizable QR anchor corners
      if (
        (row < 3 && col < 3) ||
        (row < 3 && col > 4) ||
        (row > 4 && col < 3)
      ) {
        return (row === 1 && col === 1) || (row === 1 && col === 6) || (row === 6 && col === 1)
          ? 0
          : 1;
      }
      return ((row * 7 + col * 13 + ticket.id) % 3 !== 0) ? 1 : 0;
    })
  );

  return (
    <Modal visible={visible} transparent animationType="fade" onRequestClose={onClose}>
      <View style={styles.overlay}>
        <View style={styles.dialog}>
          {/* Close icon */}
          <TouchableOpacity style={styles.closeBtn} onPress={onClose}>
            <Ionicons name="close" size={22} color="#64748B" />
          </TouchableOpacity>

          <View style={styles.header}>
            <View style={styles.badge}>
              <Ionicons
                name={isCheckedIn ? 'checkmark-circle' : 'shield-checkmark'}
                size={14}
                color={isCheckedIn ? '#059669' : Colors.primary}
              />
              <Text style={[styles.badgeText, isCheckedIn ? styles.badgeTextChecked : styles.badgeTextValid]}>
                {isCheckedIn ? 'SUDAH CHECK-IN' : 'TIKET RESMI'}
              </Text>
            </View>
            <Text style={styles.eventTitle} numberOfLines={2}>
              {ticket.event.title}
            </Text>
          </View>

          {/* QR Code Container */}
          <View style={styles.qrContainer}>
            <View style={styles.qrGridWrapper}>
              {qrGrid.map((row, rIdx) => (
                <View key={`r-${rIdx}`} style={styles.qrRow}>
                  {row.map((val, cIdx) => (
                    <View
                      key={`c-${cIdx}`}
                      style={[
                        styles.qrCell,
                        val === 1 ? styles.qrCellBlack : styles.qrCellWhite,
                      ]}
                    />
                  ))}
                </View>
              ))}
            </View>

            <Text style={styles.passCode}>{ticket.pass_code}</Text>
            <Text style={styles.scanInstruction}>
              Tunjukkan QR Code ini ke petugas saat masuk ke lokasi event
            </Text>
          </View>

          {/* Attendee Info Card */}
          <View style={styles.attendeeCard}>
            <View>
              <Text style={styles.label}>NAMA PESERTA</Text>
              <Text style={styles.attendeeName}>{ticket.user.name}</Text>
            </View>
            <View style={{ alignItems: 'flex-end' }}>
              <Text style={styles.label}>STATUS GATE</Text>
              <Text style={[styles.statusText, isCheckedIn ? { color: '#059669' } : { color: Colors.primary }]}>
                {isCheckedIn ? 'Telah Masuk' : 'Belum Digunakan'}
              </Text>
            </View>
          </View>

          {/* Actions */}
          <View style={styles.actions}>
            <TouchableOpacity style={styles.shareBtn} onPress={handleShare}>
              <Ionicons name="share-social-outline" size={16} color="#475569" />
              <Text style={styles.shareText}>Bagikan Tiket</Text>
            </TouchableOpacity>

            <TouchableOpacity style={styles.doneBtn} onPress={onClose}>
              <Text style={styles.doneText}>Tutup</Text>
            </TouchableOpacity>
          </View>
        </View>
      </View>
    </Modal>
  );
}

const styles = StyleSheet.create({
  overlay: {
    flex: 1,
    backgroundColor: 'rgba(15, 23, 42, 0.7)',
    justifyContent: 'center',
    alignItems: 'center',
    padding: 20,
  },
  dialog: {
    backgroundColor: '#FFFFFF',
    borderRadius: 24,
    padding: 24,
    width: '100%',
    maxWidth: 360,
    alignItems: 'center',
    position: 'relative',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 10 },
    shadowOpacity: 0.25,
    shadowRadius: 20,
    elevation: 8,
  },
  closeBtn: {
    position: 'absolute',
    top: 16,
    right: 16,
    width: 32,
    height: 32,
    borderRadius: 16,
    backgroundColor: '#F1F5F9',
    alignItems: 'center',
    justifyContent: 'center',
    zIndex: 10,
  },
  header: {
    alignItems: 'center',
    marginBottom: 16,
    paddingHorizontal: 16,
  },
  badge: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 20,
    backgroundColor: '#EEF2FF',
    gap: 4,
    marginBottom: 8,
  },
  badgeText: {
    fontSize: 10,
    fontWeight: '800',
    letterSpacing: 0.5,
  },
  badgeTextValid: {
    color: Colors.primary,
  },
  badgeTextChecked: {
    color: '#059669',
  },
  eventTitle: {
    fontSize: 15,
    fontWeight: '700',
    color: '#0F172A',
    textAlign: 'center',
    lineHeight: 20,
  },
  qrContainer: {
    backgroundColor: '#F8FAFC',
    borderRadius: 16,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    padding: 20,
    alignItems: 'center',
    width: '100%',
    marginBottom: 16,
  },
  qrGridWrapper: {
    width: 176,
    height: 176,
    backgroundColor: '#FFFFFF',
    padding: 8,
    borderRadius: 12,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    justifyContent: 'center',
    alignItems: 'center',
  },
  qrRow: {
    flexDirection: 'row',
  },
  qrCell: {
    width: 19,
    height: 19,
  },
  qrCellBlack: {
    backgroundColor: '#0F172A',
  },
  qrCellWhite: {
    backgroundColor: '#FFFFFF',
  },
  passCode: {
    marginTop: 12,
    fontSize: 14,
    fontWeight: '800',
    letterSpacing: 1,
    fontFamily: 'monospace',
    color: '#0F172A',
  },
  scanInstruction: {
    fontSize: 11,
    color: '#64748B',
    textAlign: 'center',
    marginTop: 4,
  },
  attendeeCard: {
    width: '100%',
    backgroundColor: '#F1F5F9',
    borderRadius: 12,
    padding: 12,
    flexDirection: 'row',
    justifyContent: 'space-between',
    marginBottom: 20,
  },
  label: {
    fontSize: 9,
    fontWeight: '700',
    color: '#64748B',
    marginBottom: 2,
  },
  attendeeName: {
    fontSize: 13,
    fontWeight: '700',
    color: '#0F172A',
  },
  statusText: {
    fontSize: 12,
    fontWeight: '700',
  },
  actions: {
    flexDirection: 'row',
    width: '100%',
    gap: 10,
  },
  shareBtn: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 12,
    borderRadius: 12,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    backgroundColor: '#FFFFFF',
    gap: 6,
  },
  shareText: {
    fontSize: 13,
    fontWeight: '600',
    color: '#334155',
  },
  doneBtn: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 12,
    borderRadius: 12,
    backgroundColor: Colors.primary,
  },
  doneText: {
    fontSize: 13,
    fontWeight: '700',
    color: '#FFFFFF',
  },
});

