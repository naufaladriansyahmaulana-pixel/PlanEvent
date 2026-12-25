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
import { TicketCard } from '../../components/TicketCard';
import { QRCodeModal } from '../../components/QRCodeModal';
import { api, TicketPass } from '../../services/api';

export default function TicketsScreen() {
  const router = useRouter();
  const [tickets, setTickets] = useState<TicketPass[]>([]);
  const [filter, setFilter] = useState<'all' | 'active' | 'history'>('all');
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [selectedTicket, setSelectedTicket] = useState<TicketPass | null>(null);
  const [modalVisible, setModalVisible] = useState(false);

  const loadTickets = async () => {
    try {
      const data = await api.getMyTickets();
      setTickets(data);
    } catch (e) {
      console.warn(e);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  useEffect(() => {
    loadTickets();
  }, []);

  const onRefresh = () => {
    setRefreshing(true);
    loadTickets();
  };

  const filteredTickets = tickets.filter((t) => {
    if (filter === 'active') return t.checkin_status !== 'checked_in';
    if (filter === 'history') return t.checkin_status === 'checked_in';
    return true;
  });

  const handleOpenQR = (ticket: TicketPass) => {
    setSelectedTicket(ticket);
    setModalVisible(true);
  };

  return (
    <View style={styles.container}>
      <Header title="E-Tiket Digital" subtitle="Pass Masuk Acara" />

      {/* Segment Tab Controls */}
      <View style={styles.segmentContainer}>
        <TouchableOpacity
          style={[styles.segmentBtn, filter === 'all' && styles.segmentBtnActive]}
          onPress={() => setFilter('all')}
        >
          <Text style={[styles.segmentText, filter === 'all' && styles.segmentTextActive]}>
            Semua ({tickets.length})
          </Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.segmentBtn, filter === 'active' && styles.segmentBtnActive]}
          onPress={() => setFilter('active')}
        >
          <Text style={[styles.segmentText, filter === 'active' && styles.segmentTextActive]}>
            Aktif
          </Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.segmentBtn, filter === 'history' && styles.segmentBtnActive]}
          onPress={() => setFilter('history')}
        >
          <Text style={[styles.segmentText, filter === 'history' && styles.segmentTextActive]}>
            Selesai
          </Text>
        </TouchableOpacity>
      </View>

      <ScrollView
        style={styles.scrollView}
        contentContainerStyle={styles.contentContainer}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} colors={[Colors.primary]} />}
      >
        {loading ? (
          <View style={styles.loadingContainer}>
            <ActivityIndicator size="large" color={Colors.primary} />
            <Text style={styles.loadingText}>Memuat e-tiket Anda...</Text>
          </View>
        ) : filteredTickets.length === 0 ? (
          <View style={styles.emptyContainer}>
            <View style={styles.emptyIconBg}>
              <Ionicons name="ticket-outline" size={48} color={Colors.primary} />
            </View>
            <Text style={styles.emptyTitle}>Belum Ada Tiket</Text>
            <Text style={styles.emptySub}>
              Anda belum memiliki tiket untuk kategori ini. Jelajahi event menarik dan dapatkan tiket Anda sekarang!
            </Text>
            <TouchableOpacity
              style={styles.exploreBtn}
              onPress={() => router.push('/(tabs)')}
              activeOpacity={0.8}
            >
              <Text style={styles.exploreBtnText}>Jelajahi Event Sekarang</Text>
              <Ionicons name="arrow-forward" size={16} color="#FFFFFF" />
            </TouchableOpacity>
          </View>
        ) : (
          filteredTickets.map((ticket) => (
            <TicketCard
              key={ticket.id}
              ticket={ticket}
              onPressQR={() => handleOpenQR(ticket)}
            />
          ))
        )}
      </ScrollView>

      {/* QR Code Modal */}
      <QRCodeModal
        visible={modalVisible}
        ticket={selectedTicket}
        onClose={() => setModalVisible(false)}
      />
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#F8FAFC',
  },
  segmentContainer: {
    flexDirection: 'row',
    backgroundColor: '#E2E8F0',
    borderRadius: 12,
    padding: 3,
    marginHorizontal: 16,
    marginVertical: 12,
  },
  segmentBtn: {
    flex: 1,
    paddingVertical: 8,
    alignItems: 'center',
    borderRadius: 9,
  },
  segmentBtnActive: {
    backgroundColor: '#FFFFFF',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.08,
    shadowRadius: 4,
    elevation: 2,
  },
  segmentText: {
    fontSize: 12,
    fontWeight: '600',
    color: '#64748B',
  },
  segmentTextActive: {
    color: Colors.primary,
    fontWeight: '800',
  },
  scrollView: {
    flex: 1,
  },
  contentContainer: {
    paddingHorizontal: 16,
    paddingBottom: 30,
    paddingTop: 4,
  },
  loadingContainer: {
    paddingVertical: 60,
    alignItems: 'center',
    gap: 10,
  },
  loadingText: {
    fontSize: 13,
    color: '#64748B',
  },
  emptyContainer: {
    paddingVertical: 60,
    alignItems: 'center',
    paddingHorizontal: 24,
  },
  emptyIconBg: {
    width: 80,
    height: 80,
    borderRadius: 40,
    backgroundColor: '#EEF2FF',
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 16,
  },
  emptyTitle: {
    fontSize: 18,
    fontWeight: '800',
    color: '#0F172A',
    marginBottom: 6,
  },
  emptySub: {
    fontSize: 13,
    color: '#64748B',
    textAlign: 'center',
    lineHeight: 20,
    marginBottom: 20,
  },
  exploreBtn: {
    backgroundColor: Colors.primary,
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 12,
    paddingHorizontal: 20,
    borderRadius: 12,
    gap: 8,
  },
  exploreBtnText: {
    color: '#FFFFFF',
    fontSize: 14,
    fontWeight: '700',
  },
});

