import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  Image,
  TouchableOpacity,
  ActivityIndicator,
  Alert,
} from 'react-native';
import { useLocalSearchParams, useRouter } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { Colors } from '../../constants/Colors';
import { api, EventItem } from '../../services/api';

export default function EventDetailScreen() {
  const { id } = useLocalSearchParams();
  const router = useRouter();
  const [event, setEvent] = useState<EventItem | null>(null);
  const [loading, setLoading] = useState(true);
  const [isRegistered, setIsRegistered] = useState(false);

  useEffect(() => {
    async function fetchDetail() {
      if (!id) return;
      try {
        const data = await api.getEventDetail(id as string);
        setEvent(data);
      } catch (e) {
        console.warn(e);
      } finally {
        setLoading(false);
      }
    }
    fetchDetail();
  }, [id]);

  const handleRegister = () => {
    Alert.alert(
      'Konfirmasi Pendaftaran',
      `Apakah Anda ingin mendaftar tiket untuk:\n"${event?.title}"?`,
      [
        { text: 'Batal', style: 'cancel' },
        {
          text: 'Ya, Dapatkan Tiket',
          onPress: () => {
            setIsRegistered(true);
            Alert.alert(
              '🎉 Pendaftaran Berhasil!',
              'E-Tiket resmi Anda telah dibuat. Silakan cek tab "Tiket Saya" untuk melihat QR Code pass.',
              [
                {
                  text: 'Lihat Tiket Saya',
                  onPress: () => router.push('/(tabs)/tickets'),
                },
                { text: 'Tutup', style: 'cancel' },
              ]
            );
          },
        },
      ]
    );
  };

  if (loading) {
    return (
      <View style={styles.loadingCenter}>
        <ActivityIndicator size="large" color={Colors.primary} />
        <Text style={styles.loadingText}>Memuat detail event...</Text>
      </View>
    );
  }

  if (!event) {
    return (
      <View style={styles.loadingCenter}>
        <Text style={styles.errorText}>Event tidak ditemukan.</Text>
      </View>
    );
  }

  return (
    <View style={styles.container}>
      <ScrollView style={styles.scrollView} showsVerticalScrollIndicator={false}>
        {/* Banner Hero */}
        <View style={styles.bannerContainer}>
          <Image
            source={{ uri: event.banner_url || 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800' }}
            style={styles.bannerImage}
            resizeMode="cover"
          />
          {event.category && (
            <View style={styles.categoryBadge}>
              <Text style={styles.categoryText}>{event.category}</Text>
            </View>
          )}
        </View>

        {/* Content Body */}
        <View style={styles.body}>
          <Text style={styles.title}>{event.title}</Text>

          {/* Organizer Card */}
          <View style={styles.organizerRow}>
            <View style={styles.orgAvatar}>
              <Ionicons name="shield-checkmark" size={16} color={Colors.primary} />
            </View>
            <View>
              <Text style={styles.orgLabel}>DISELENGGARAKAN OLEH</Text>
              <Text style={styles.orgName}>{event.organizer?.name || 'PlanEvent Verified Partner'}</Text>
            </View>
          </View>

          {/* Date, Time & Location Cards */}
          <View style={styles.metaCardsContainer}>
            <View style={styles.metaCard}>
              <View style={[styles.metaIconBg, { backgroundColor: '#EEF2FF' }]}>
                <Ionicons name="calendar-outline" size={20} color={Colors.primary} />
              </View>
              <View style={{ flex: 1 }}>
                <Text style={styles.metaLabel}>TANGGAL & HARI</Text>
                <Text style={styles.metaVal}>{event.date_formatted || '20 Nov 2026'}</Text>
                <Text style={styles.metaSub}>Waktu Indonesia Barat</Text>
              </View>
            </View>

            <View style={styles.metaCard}>
              <View style={[styles.metaIconBg, { backgroundColor: '#ECFDF5' }]}>
                <Ionicons name="location-outline" size={20} color="#059669" />
              </View>
              <View style={{ flex: 1 }}>
                <Text style={styles.metaLabel}>LOKASI & VENUE</Text>
                <Text style={styles.metaVal}>{event.location}</Text>
                <Text style={styles.metaSub}>Akses transportasi mudah</Text>
              </View>
            </View>
          </View>

          {/* Description */}
          <View style={styles.section}>
            <Text style={styles.sectionTitle}>Tentang Event Ini</Text>
            <Text style={styles.descriptionText}>{event.description}</Text>
          </View>

          {/* Rundown / Schedules */}
          {event.schedules && event.schedules.length > 0 && (
            <View style={styles.section}>
              <Text style={styles.sectionTitle}>Susunan Rundown Acara</Text>
              <View style={styles.scheduleList}>
                {event.schedules.map((item, index) => (
                  <View key={item.id} style={styles.scheduleItem}>
                    <View style={styles.timelineCol}>
                      <View style={styles.timelineDot} />
                      {index < (event.schedules?.length || 0) - 1 && <View style={styles.timelineLine} />}
                    </View>
                    <View style={styles.scheduleContent}>
                      <Text style={styles.scheduleTime}>
                        {item.start_time} - {item.end_time} WIB
                      </Text>
                      <Text style={styles.scheduleTitle}>{item.title}</Text>
                      {item.speaker && (
                        <Text style={styles.scheduleSpeaker}>Pembicara: {item.speaker}</Text>
                      )}
                    </View>
                  </View>
                ))}
              </View>
            </View>
          )}
        </View>
      </ScrollView>

      {/* Sticky Bottom Action Bar */}
      <View style={styles.bottomBar}>
        <View style={styles.priceContainer}>
          <Text style={styles.priceLabel}>Biaya Tiket</Text>
          <Text style={styles.priceAmount}>
            {event.price === 0 ? 'Gratis' : (event.price_formatted || `Rp ${event.price.toLocaleString('id-ID')}`)}
          </Text>
        </View>

        <TouchableOpacity
          style={[styles.actionBtn, isRegistered && styles.actionBtnRegistered]}
          onPress={handleRegister}
          disabled={isRegistered}
          activeOpacity={0.8}
        >
          <Ionicons
            name={isRegistered ? 'checkmark-circle' : 'ticket-outline'}
            size={18}
            color="#FFFFFF"
          />
          <Text style={styles.actionBtnText}>
            {isRegistered ? 'Tiket Terdaftar' : 'Daftar Sekarang'}
          </Text>
        </TouchableOpacity>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#FFFFFF',
  },
  loadingCenter: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 10,
  },
  loadingText: {
    fontSize: 13,
    color: '#64748B',
  },
  errorText: {
    fontSize: 14,
    color: '#EF4444',
  },
  scrollView: {
    flex: 1,
  },
  bannerContainer: {
    width: '100%',
    height: 220,
    backgroundColor: '#EEF2FF',
    position: 'relative',
  },
  bannerImage: {
    width: '100%',
    height: '100%',
  },
  categoryBadge: {
    position: 'absolute',
    top: 14,
    left: 14,
    backgroundColor: 'rgba(15, 23, 42, 0.8)',
    paddingHorizontal: 12,
    paddingVertical: 5,
    borderRadius: 8,
  },
  categoryText: {
    color: '#FFFFFF',
    fontSize: 11,
    fontWeight: '700',
    textTransform: 'uppercase',
  },
  body: {
    padding: 20,
    paddingBottom: 100,
  },
  title: {
    fontSize: 20,
    fontWeight: '800',
    color: '#0F172A',
    lineHeight: 28,
    marginBottom: 14,
  },
  organizerRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
    padding: 12,
    backgroundColor: '#F8FAFC',
    borderRadius: 14,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    marginBottom: 16,
  },
  orgAvatar: {
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: '#EEF2FF',
    alignItems: 'center',
    justifyContent: 'center',
  },
  orgLabel: {
    fontSize: 9,
    fontWeight: '700',
    color: '#94A3B8',
    letterSpacing: 0.5,
  },
  orgName: {
    fontSize: 13,
    fontWeight: '700',
    color: '#1E293B',
  },
  metaCardsContainer: {
    gap: 10,
    marginBottom: 20,
  },
  metaCard: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 14,
    borderRadius: 16,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    backgroundColor: '#FFFFFF',
    gap: 12,
  },
  metaIconBg: {
    width: 42,
    height: 42,
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
  },
  metaLabel: {
    fontSize: 9,
    fontWeight: '700',
    color: '#64748B',
    letterSpacing: 0.5,
  },
  metaVal: {
    fontSize: 14,
    fontWeight: '700',
    color: '#0F172A',
    marginTop: 2,
  },
  metaSub: {
    fontSize: 11,
    color: '#94A3B8',
    marginTop: 1,
  },
  section: {
    marginBottom: 22,
  },
  sectionTitle: {
    fontSize: 16,
    fontWeight: '800',
    color: '#0F172A',
    marginBottom: 10,
  },
  descriptionText: {
    fontSize: 14,
    color: '#475569',
    lineHeight: 22,
  },
  scheduleList: {
    marginTop: 4,
  },
  scheduleItem: {
    flexDirection: 'row',
    marginBottom: 16,
  },
  timelineCol: {
    width: 24,
    alignItems: 'center',
  },
  timelineDot: {
    width: 10,
    height: 10,
    borderRadius: 5,
    backgroundColor: Colors.primary,
    marginTop: 4,
  },
  timelineLine: {
    width: 2,
    flex: 1,
    backgroundColor: '#E2E8F0',
    marginVertical: 4,
  },
  scheduleContent: {
    flex: 1,
    paddingLeft: 10,
  },
  scheduleTime: {
    fontSize: 11,
    fontWeight: '700',
    color: Colors.primary,
  },
  scheduleTitle: {
    fontSize: 14,
    fontWeight: '700',
    color: '#1E293B',
    marginTop: 2,
  },
  scheduleSpeaker: {
    fontSize: 12,
    color: '#64748B',
    marginTop: 2,
  },
  bottomBar: {
    position: 'absolute',
    bottom: 0,
    left: 0,
    right: 0,
    backgroundColor: '#FFFFFF',
    borderTopWidth: 1,
    borderTopColor: '#E2E8F0',
    paddingHorizontal: 20,
    paddingVertical: 14,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    elevation: 10,
  },
  priceContainer: {
    flex: 1,
  },
  priceLabel: {
    fontSize: 11,
    color: '#64748B',
  },
  priceAmount: {
    fontSize: 18,
    fontWeight: '800',
    color: '#0F172A',
  },
  actionBtn: {
    backgroundColor: Colors.primary,
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 12,
    paddingHorizontal: 24,
    borderRadius: 14,
    gap: 8,
    shadowColor: Colors.primary,
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.3,
    shadowRadius: 8,
  },
  actionBtnRegistered: {
    backgroundColor: '#10B981',
  },
  actionBtnText: {
    color: '#FFFFFF',
    fontSize: 14,
    fontWeight: '700',
  },
});

