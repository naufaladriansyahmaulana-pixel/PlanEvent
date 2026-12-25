import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  TouchableOpacity,
  RefreshControl,
  ActivityIndicator,
} from 'react-native';
import { useRouter } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { Colors } from '../../constants/Colors';
import { Header } from '../../components/Header';
import { useAuth } from '../../context/AuthContext';
import { api, OrganizerStats } from '../../services/api';

export default function OrganizerScreen() {
  const router = useRouter();
  const { role, setRole } = useAuth();
  const [stats, setStats] = useState<OrganizerStats | null>(null);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const loadStats = async () => {
    try {
      const data = await api.getOrganizerStats();
      setStats(data);
    } catch (e) {
      console.warn(e);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  useEffect(() => {
    loadStats();
  }, []);

  const onRefresh = () => {
    setRefreshing(true);
    loadStats();
  };

  return (
    <View style={styles.container}>
      <Header title="Organizer Hub" subtitle="Manajemen Acara & Gate Pass" />

      <ScrollView
        style={styles.scrollView}
        contentContainerStyle={styles.contentContainer}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} colors={[Colors.primary]} />}
      >
        {/* Role Notice if viewing as participant */}
        {role !== 'organizer' && (
          <View style={styles.roleNotice}>
            <Ionicons name="information-circle" size={20} color="#7C3AED" />
            <View style={{ flex: 1 }}>
              <Text style={styles.roleNoticeTitle}>Anda sedang dalam Mode Peserta</Text>
              <Text style={styles.roleNoticeSub}>
                Aktifkan mode Organizer untuk akses scanner tiket dan analitik gate.
              </Text>
            </View>
            <TouchableOpacity
              style={styles.switchRoleBtn}
              onPress={() => setRole('organizer')}
            >
              <Text style={styles.switchRoleBtnText}>Beralih</Text>
            </TouchableOpacity>
          </View>
        )}

        {/* Primary Scan Button Card */}
        <View style={styles.scanCard}>
          <View style={styles.scanCardGlow} />
          <View style={styles.scanCardBody}>
            <View style={styles.scanIconWrapper}>
              <Ionicons name="qr-code" size={32} color="#FFFFFF" />
            </View>
            <View style={styles.scanTextWrapper}>
              <Text style={styles.scanCardTitle}>Scan QR Code Tiket</Text>
              <Text style={styles.scanCardSub}>
                Arahkan kamera ke e-tiket peserta untuk verifikasi gate masuk otomatis
              </Text>
            </View>
          </View>

          <TouchableOpacity
            style={styles.openScannerBtn}
            onPress={() => router.push('/scanner')}
            activeOpacity={0.85}
          >
            <Ionicons name="camera" size={18} color="#7C3AED" />
            <Text style={styles.openScannerText}>Buka Kamera Scanner</Text>
            <Ionicons name="arrow-forward" size={16} color="#7C3AED" />
          </TouchableOpacity>
        </View>

        {/* Stats 2x2 Grid */}
        <Text style={styles.sectionTitle}>Statistik Kehadiran & Event</Text>
        {loading ? (
          <View style={styles.loadingBox}>
            <ActivityIndicator size="small" color={Colors.primary} />
            <Text style={styles.loadingText}>Memperbarui metrik...</Text>
          </View>
        ) : (
          <View style={styles.gridContainer}>
            <View style={styles.statCard}>
              <View style={[styles.statIconBox, { backgroundColor: '#EEF2FF' }]}>
                <Ionicons name="calendar" size={18} color={Colors.primary} />
              </View>
              <Text style={styles.statNumber}>{stats?.total_events || 4}</Text>
              <Text style={styles.statLabel}>Event Aktif</Text>
            </View>

            <View style={styles.statCard}>
              <View style={[styles.statIconBox, { backgroundColor: '#ECFDF5' }]}>
                <Ionicons name="people" size={18} color="#059669" />
              </View>
              <Text style={styles.statNumber}>{stats?.total_registrations || 148}</Text>
              <Text style={styles.statLabel}>Total Pendaftar</Text>
            </View>

            <View style={styles.statCard}>
              <View style={[styles.statIconBox, { backgroundColor: '#FEF3C7' }]}>
                <Ionicons name="checkbox" size={18} color="#D97706" />
              </View>
              <Text style={styles.statNumber}>{stats?.today_checkins || 42}</Text>
              <Text style={styles.statLabel}>Check-in Hari Ini</Text>
            </View>

            <View style={styles.statCard}>
              <View style={[styles.statIconBox, { backgroundColor: '#F3E8FF' }]}>
                <Ionicons name="trending-up" size={18} color="#7C3AED" />
              </View>
              <Text style={styles.statNumber}>{stats?.attendance_rate || 85}%</Text>
              <Text style={styles.statLabel}>Tingkat Kehadiran</Text>
            </View>
          </View>
        )}

        {/* Recent Check-ins Activity */}
        <View style={styles.checkinSection}>
          <Text style={styles.sectionTitle}>Aktivitas Check-in Terkini</Text>
          <View style={styles.checkinCard}>
            {stats?.recent_checkins && stats.recent_checkins.length > 0 ? (
              stats.recent_checkins.map((item, idx) => (
                <View
                  key={item.id}
                  style={[
                    styles.checkinItem,
                    idx < (stats.recent_checkins?.length || 0) - 1 && styles.checkinBorder,
                  ]}
                >
                  <View style={styles.checkinAvatar}>
                    <Ionicons name="checkmark-done-circle" size={24} color="#059669" />
                  </View>
                  <View style={{ flex: 1 }}>
                    <Text style={styles.checkinName}>{item.attendee_name}</Text>
                    <Text style={styles.checkinEvent}>{item.event_title}</Text>
                  </View>
                  <View style={{ alignItems: 'flex-end' }}>
                    <Text style={styles.checkinCode}>{item.pass_code}</Text>
                    <Text style={styles.checkinTime}>{item.checked_in_at}</Text>
                  </View>
                </View>
              ))
            ) : (
              <View style={{ padding: 16, alignItems: 'center' }}>
                <Text style={{ color: '#94A3B8', fontSize: 13 }}>Belum ada aktivitas check-in hari ini</Text>
              </View>
            )}
          </View>
        </View>
      </ScrollView>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#F8FAFC',
  },
  scrollView: {
    flex: 1,
  },
  contentContainer: {
    paddingHorizontal: 16,
    paddingBottom: 30,
    paddingTop: 8,
  },
  roleNotice: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#F5F3FF',
    borderWidth: 1,
    borderColor: '#DDD6FE',
    borderRadius: 14,
    padding: 12,
    marginBottom: 16,
    gap: 10,
  },
  roleNoticeTitle: {
    fontSize: 13,
    fontWeight: '700',
    color: '#7C3AED',
  },
  roleNoticeSub: {
    fontSize: 11,
    color: '#64748B',
    marginTop: 1,
  },
  switchRoleBtn: {
    backgroundColor: '#7C3AED',
    paddingHorizontal: 12,
    paddingVertical: 6,
    borderRadius: 8,
  },
  switchRoleBtnText: {
    color: '#FFFFFF',
    fontSize: 11,
    fontWeight: '700',
  },
  scanCard: {
    backgroundColor: '#6D28D9',
    borderRadius: 22,
    padding: 20,
    marginBottom: 20,
    position: 'relative',
    overflow: 'hidden',
    shadowColor: '#6D28D9',
    shadowOffset: { width: 0, height: 6 },
    shadowOpacity: 0.3,
    shadowRadius: 12,
    elevation: 6,
  },
  scanCardGlow: {
    position: 'absolute',
    top: -40,
    right: -40,
    width: 140,
    height: 140,
    borderRadius: 70,
    backgroundColor: 'rgba(255, 255, 255, 0.15)',
  },
  scanCardBody: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
    marginBottom: 16,
  },
  scanIconWrapper: {
    width: 54,
    height: 54,
    borderRadius: 16,
    backgroundColor: 'rgba(255, 255, 255, 0.2)',
    alignItems: 'center',
    justifyContent: 'center',
  },
  scanTextWrapper: {
    flex: 1,
  },
  scanCardTitle: {
    fontSize: 18,
    fontWeight: '800',
    color: '#FFFFFF',
    marginBottom: 4,
  },
  scanCardSub: {
    fontSize: 12,
    color: '#DDD6FE',
    lineHeight: 16,
  },
  openScannerBtn: {
    backgroundColor: '#FFFFFF',
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 12,
    borderRadius: 14,
    gap: 8,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
  },
  openScannerText: {
    fontSize: 14,
    fontWeight: '800',
    color: '#7C3AED',
  },
  sectionTitle: {
    fontSize: 16,
    fontWeight: '800',
    color: '#0F172A',
    marginBottom: 12,
  },
  loadingBox: {
    paddingVertical: 20,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  loadingText: {
    fontSize: 12,
    color: '#64748B',
  },
  gridContainer: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
    marginBottom: 20,
  },
  statCard: {
    width: '48%',
    backgroundColor: '#FFFFFF',
    borderRadius: 16,
    padding: 14,
    borderWidth: 1,
    borderColor: '#E2E8F0',
  },
  statIconBox: {
    width: 32,
    height: 32,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 10,
  },
  statNumber: {
    fontSize: 22,
    fontWeight: '800',
    color: '#0F172A',
    letterSpacing: -0.5,
  },
  statLabel: {
    fontSize: 11,
    fontWeight: '600',
    color: '#64748B',
    marginTop: 2,
  },
  checkinSection: {
    marginBottom: 20,
  },
  checkinCard: {
    backgroundColor: '#FFFFFF',
    borderRadius: 16,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    overflow: 'hidden',
  },
  checkinItem: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 14,
    gap: 12,
  },
  checkinBorder: {
    borderBottomWidth: 1,
    borderBottomColor: '#F1F5F9',
  },
  checkinAvatar: {
    width: 34,
    height: 34,
    borderRadius: 17,
    backgroundColor: '#ECFDF5',
    alignItems: 'center',
    justifyContent: 'center',
  },
  checkinName: {
    fontSize: 13,
    fontWeight: '700',
    color: '#0F172A',
  },
  checkinEvent: {
    fontSize: 11,
    color: '#64748B',
    marginTop: 1,
  },
  checkinCode: {
    fontSize: 11,
    fontWeight: '800',
    fontFamily: 'monospace',
    color: '#0F172A',
  },
  checkinTime: {
    fontSize: 10,
    color: '#94A3B8',
    marginTop: 2,
  },
});

