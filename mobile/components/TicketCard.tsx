import React from 'react';
import { View, Text, StyleSheet, TouchableOpacity } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { Colors } from '../constants/Colors';
import { TicketPass } from '../services/api';

interface TicketCardProps {
  ticket: TicketPass;
  onPressQR: () => void;
}

export function TicketCard({ ticket, onPressQR }: TicketCardProps) {
  const isCheckedIn = ticket.checkin_status === 'checked_in';

  return (
    <View style={styles.card}>
      {/* Top Section */}
      <View style={styles.topSection}>
        <View style={styles.headerRow}>
          <View style={styles.badgeRow}>
            <View style={[styles.statusBadge, isCheckedIn ? styles.badgeCheckedIn : styles.badgeValid]}>
              <Ionicons
                name={isCheckedIn ? 'checkmark-circle' : 'time-outline'}
                size={12}
                color={isCheckedIn ? '#059669' : '#4F46E5'}
              />
              <Text style={[styles.statusText, isCheckedIn ? styles.textCheckedIn : styles.textValid]}>
                {isCheckedIn ? 'Checked-In' : 'Tiket Aktif'}
              </Text>
            </View>
            {ticket.event.category && (
              <Text style={styles.categoryBadge}>{ticket.event.category}</Text>
            )}
          </View>

          <Text style={styles.passCode}>{ticket.pass_code}</Text>
        </View>

        <Text style={styles.title} numberOfLines={2}>
          {ticket.event.title}
        </Text>

        <View style={styles.infoGrid}>
          <View style={styles.infoCol}>
            <Text style={styles.infoLabel}>TANGGAL & WAKTU</Text>
            <Text style={styles.infoValue}>
              {ticket.event.date_formatted || '20 Nov 2026'}
            </Text>
            <Text style={styles.infoSub}>09:00 - 15:30 WIB</Text>
          </View>

          <View style={styles.infoCol}>
            <Text style={styles.infoLabel}>LOKASI</Text>
            <Text style={styles.infoValue} numberOfLines={1}>
              {ticket.event.location}
            </Text>
            <Text style={styles.infoSub}>Gate Masuk: Hall A</Text>
          </View>
        </View>
      </View>

      {/* Ticket Cutout & Perforated Line */}
      <View style={styles.cutoutContainer}>
        <View style={[styles.cutoutCircle, styles.cutoutLeft]} />
        <View style={styles.dashedLine} />
        <View style={[styles.cutoutCircle, styles.cutoutRight]} />
      </View>

      {/* Bottom Section with QR Action */}
      <View style={styles.bottomSection}>
        <View style={styles.attendeeContainer}>
          <Ionicons name="person-circle-outline" size={20} color="#64748B" />
          <View>
            <Text style={styles.attendeeName}>{ticket.user.name}</Text>
            <Text style={styles.attendeeEmail}>{ticket.user.email}</Text>
          </View>
        </View>

        <TouchableOpacity
          style={styles.qrButton}
          onPress={onPressQR}
          activeOpacity={0.8}
        >
          <Ionicons name="qr-code-outline" size={16} color="#FFFFFF" />
          <Text style={styles.qrButtonText}>Tampilkan QR</Text>
        </TouchableOpacity>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  card: {
    backgroundColor: '#FFFFFF',
    borderRadius: 20,
    marginBottom: 20,
    borderWidth: 1,
    borderColor: 'rgba(226, 232, 240, 0.9)',
    overflow: 'hidden',
    shadowColor: '#0F172A',
    shadowOffset: { width: 0, height: 6 },
    shadowOpacity: 0.08,
    shadowRadius: 14,
    elevation: 3,
  },
  topSection: {
    padding: 18,
    backgroundColor: '#FFFFFF',
  },
  headerRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 10,
  },
  badgeRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  statusBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: 6,
    gap: 4,
  },
  statusText: {
    fontSize: 11,
    fontWeight: '700',
  },
  badgeValid: {
    backgroundColor: '#EEF2FF',
  },
  textValid: {
    color: '#4F46E5',
    fontSize: 11,
    fontWeight: '700',
  },
  badgeCheckedIn: {
    backgroundColor: '#ECFDF5',
  },
  textCheckedIn: {
    color: '#059669',
    fontSize: 11,
    fontWeight: '700',
  },
  categoryBadge: {
    fontSize: 11,
    fontWeight: '600',
    color: '#64748B',
  },
  passCode: {
    fontSize: 12,
    fontWeight: '800',
    color: '#0F172A',
    letterSpacing: 0.5,
    fontFamily: 'monospace',
  },
  title: {
    fontSize: 17,
    fontWeight: '800',
    color: '#0F172A',
    lineHeight: 22,
    marginBottom: 14,
  },
  infoGrid: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    backgroundColor: '#F8FAFC',
    padding: 12,
    borderRadius: 12,
  },
  infoCol: {
    flex: 1,
    paddingRight: 6,
  },
  infoLabel: {
    fontSize: 9,
    fontWeight: '700',
    color: '#94A3B8',
    letterSpacing: 0.5,
    marginBottom: 3,
  },
  infoValue: {
    fontSize: 12,
    fontWeight: '700',
    color: '#1E293B',
  },
  infoSub: {
    fontSize: 10,
    color: '#64748B',
    marginTop: 1,
  },
  cutoutContainer: {
    height: 24,
    backgroundColor: '#FFFFFF',
    position: 'relative',
    justifyContent: 'center',
    alignItems: 'center',
  },
  cutoutCircle: {
    position: 'absolute',
    width: 24,
    height: 24,
    borderRadius: 12,
    backgroundColor: '#F8FAFC',
    borderWidth: 1,
    borderColor: '#E2E8F0',
  },
  cutoutLeft: {
    left: -12,
  },
  cutoutRight: {
    right: -12,
  },
  dashedLine: {
    width: '84%',
    height: 1,
    borderWidth: 1,
    borderColor: '#CBD5E1',
    borderStyle: 'dashed',
  },
  bottomSection: {
    backgroundColor: '#FFFFFF',
    paddingHorizontal: 18,
    paddingBottom: 16,
    paddingTop: 4,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  attendeeContainer: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    flex: 1,
  },
  attendeeName: {
    fontSize: 13,
    fontWeight: '700',
    color: '#0F172A',
  },
  attendeeEmail: {
    fontSize: 11,
    color: '#64748B',
  },
  qrButton: {
    backgroundColor: Colors.primary,
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 8,
    paddingHorizontal: 14,
    borderRadius: 10,
    gap: 6,
    shadowColor: Colors.primary,
    shadowOffset: { width: 0, height: 3 },
    shadowOpacity: 0.3,
    shadowRadius: 5,
    elevation: 3,
  },
  qrButtonText: {
    color: '#FFFFFF',
    fontSize: 12,
    fontWeight: '700',
  },
});

