import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  TextInput,
  TouchableOpacity,
  RefreshControl,
  ActivityIndicator,
} from 'react-native';
import { useRouter } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { Colors } from '../../constants/Colors';
import { Header } from '../../components/Header';
import { CategoryChip } from '../../components/CategoryChip';
import { EventCard } from '../../components/EventCard';
import { api, EventItem } from '../../services/api';

export default function ExploreScreen() {
  const router = useRouter();
  const [events, setEvents] = useState<EventItem[]>([]);
  const [categories, setCategories] = useState<Array<{ id: number; name: string; count?: number }>>([]);
  const [selectedCategory, setSelectedCategory] = useState<string>('Semua');
  const [searchQuery, setSearchQuery] = useState('');
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const loadData = async (cat?: string, search?: string) => {
    try {
      const activeCat = cat !== undefined ? cat : selectedCategory;
      const catParam = activeCat === 'Semua' ? undefined : activeCat;
      const [eventsData, catData] = await Promise.all([
        api.getEvents({ category: catParam, search: search !== undefined ? search : searchQuery }),
        api.getCategories(),
      ]);
      setEvents(eventsData);
      setCategories(catData);
    } catch (e) {
      console.warn(e);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  useEffect(() => {
    loadData();
  }, []);

  const onRefresh = () => {
    setRefreshing(true);
    loadData();
  };

  const handleCategorySelect = (name: string) => {
    setSelectedCategory(name);
    setLoading(true);
    loadData(name, searchQuery);
  };

  const handleSearchSubmit = () => {
    setLoading(true);
    loadData(selectedCategory, searchQuery);
  };

  return (
    <View style={styles.container}>
      <Header />

      <ScrollView
        style={styles.scrollView}
        contentContainerStyle={styles.contentContainer}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} colors={[Colors.primary]} />}
      >
        {/* Search input bar */}
        <View style={styles.searchSection}>
          <View style={styles.searchBar}>
            <Ionicons name="search" size={20} color="#94A3B8" />
            <TextInput
              style={styles.searchInput}
              placeholder="Cari nama event, topik, atau lokasi..."
              placeholderTextColor="#94A3B8"
              value={searchQuery}
              onChangeText={setSearchQuery}
              onSubmitEditing={handleSearchSubmit}
              returnKeyType="search"
            />
            {searchQuery.length > 0 && (
              <TouchableOpacity
                onPress={() => {
                  setSearchQuery('');
                  loadData(selectedCategory, '');
                }}
              >
                <Ionicons name="close-circle" size={18} color="#94A3B8" />
              </TouchableOpacity>
            )}
          </View>
        </View>

        {/* Featured Hero Banner */}
        <View style={styles.bannerCard}>
          <View style={styles.bannerContent}>
            <View style={styles.bannerPill}>
              <Ionicons name="sparkles" size={12} color="#FFFFFF" />
              <Text style={styles.bannerPillText}>EDISI 2026</Text>
            </View>
            <Text style={styles.bannerTitle}>Temukan Pengalaman Baru & Perluas Jaringan</Text>
            <Text style={styles.bannerSub}>Daftar seminar, workshop, & kompetisi dalam satu aplikasi praktis.</Text>
          </View>
        </View>

        {/* Category Pills */}
        <View style={styles.categorySection}>
          <Text style={styles.sectionTitle}>Kategori Event</Text>
          <ScrollView
            horizontal
            showsHorizontalScrollIndicator={false}
            contentContainerStyle={styles.categoryScroll}
          >
            <CategoryChip
              label="Semua Kategori"
              isSelected={selectedCategory === 'Semua'}
              onPress={() => handleCategorySelect('Semua')}
            />
            {categories.map((cat) => (
              <CategoryChip
                key={cat.id}
                label={cat.name}
                count={cat.count}
                isSelected={selectedCategory === cat.name}
                onPress={() => handleCategorySelect(cat.name)}
              />
            ))}
          </ScrollView>
        </View>

        {/* Event List Section */}
        <View style={styles.eventSection}>
          <View style={styles.sectionHeader}>
            <Text style={styles.sectionTitle}>
              {selectedCategory === 'Semua' ? 'Event Pilihan & Terpopuler' : `Kategori: ${selectedCategory}`}
            </Text>
            <Text style={styles.countBadge}>{events.length} event</Text>
          </View>

          {loading ? (
            <View style={styles.loadingContainer}>
              <ActivityIndicator size="large" color={Colors.primary} />
              <Text style={styles.loadingText}>Memuat event...</Text>
            </View>
          ) : events.length === 0 ? (
            <View style={styles.emptyContainer}>
              <Ionicons name="search-outline" size={48} color="#CBD5E1" />
              <Text style={styles.emptyTitle}>Event Tidak Ditemukan</Text>
              <Text style={styles.emptySub}>Coba kata kunci lain atau pilih kategori yang berbeda.</Text>
            </View>
          ) : (
            events.map((event) => (
              <EventCard
                key={event.id}
                event={event}
                onPress={() => router.push(`/event/${event.id}`)}
              />
            ))
          )}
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
    paddingBottom: 30,
  },
  searchSection: {
    paddingHorizontal: 16,
    paddingTop: 16,
    paddingBottom: 8,
  },
  searchBar: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#FFFFFF',
    borderRadius: 14,
    paddingHorizontal: 14,
    height: 48,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    shadowColor: '#0F172A',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 6,
    elevation: 2,
    gap: 10,
  },
  searchInput: {
    flex: 1,
    fontSize: 14,
    color: '#0F172A',
  },
  bannerCard: {
    marginHorizontal: 16,
    marginTop: 10,
    marginBottom: 16,
    backgroundColor: '#4338CA',
    borderRadius: 20,
    padding: 20,
    overflow: 'hidden',
  },
  bannerContent: {
    maxWidth: '92%',
  },
  bannerPill: {
    flexDirection: 'row',
    alignItems: 'center',
    alignSelf: 'flex-start',
    backgroundColor: 'rgba(255, 255, 255, 0.2)',
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: 20,
    gap: 4,
    marginBottom: 10,
  },
  bannerPillText: {
    fontSize: 10,
    fontWeight: '800',
    color: '#FFFFFF',
    letterSpacing: 0.5,
  },
  bannerTitle: {
    fontSize: 18,
    fontWeight: '800',
    color: '#FFFFFF',
    lineHeight: 24,
    marginBottom: 6,
  },
  bannerSub: {
    fontSize: 12,
    color: '#C7D2FE',
    lineHeight: 18,
  },
  categorySection: {
    marginBottom: 16,
  },
  sectionTitle: {
    fontSize: 16,
    fontWeight: '800',
    color: '#0F172A',
    paddingHorizontal: 16,
    marginBottom: 12,
  },
  categoryScroll: {
    paddingHorizontal: 16,
  },
  eventSection: {
    paddingHorizontal: 16,
  },
  sectionHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 12,
  },
  countBadge: {
    fontSize: 12,
    fontWeight: '600',
    color: '#64748B',
  },
  loadingContainer: {
    paddingVertical: 50,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 10,
  },
  loadingText: {
    fontSize: 13,
    color: '#64748B',
  },
  emptyContainer: {
    paddingVertical: 60,
    alignItems: 'center',
    justifyContent: 'center',
    paddingHorizontal: 30,
  },
  emptyTitle: {
    fontSize: 16,
    fontWeight: '700',
    color: '#334155',
    marginTop: 12,
  },
  emptySub: {
    fontSize: 12,
    color: '#64748B',
    textAlign: 'center',
    marginTop: 4,
  },
});

