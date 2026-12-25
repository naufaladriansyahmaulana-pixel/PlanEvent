import React, { useState } from 'react';
import { View, Text, StyleSheet, Image, TouchableOpacity } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { Colors } from '../constants/Colors';
import { EventItem } from '../services/api';

interface EventCardProps {
  event: EventItem;
  onPress: () => void;
}

export function EventCard({ event, onPress }: EventCardProps) {
  const [bookmarked, setBookmarked] = useState(false);

  return (
    <TouchableOpacity
      style={styles.card}
      onPress={onPress}
      activeOpacity={0.9}
    >
      {/* Banner Image */}
      <View style={styles.imageContainer}>
        <Image
          source={{ uri: event.banner_url || 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800' }}
          style={styles.image}
          resizeMode="cover"
        />
        {/* Category Badge */}
        {event.category && (
          <View style={styles.categoryBadge}>
            <Text style={styles.categoryText}>{event.category}</Text>
          </View>
        )}

        {/* Bookmark Icon */}
        <TouchableOpacity
          style={styles.bookmarkButton}
          onPress={(e) => {
            e.stopPropagation();
            setBookmarked(!bookmarked);
          }}
          activeOpacity={0.8}
        >
          <Ionicons
            name={bookmarked ? 'bookmark' : 'bookmark-outline'}
            size={18}
            color={bookmarked ? Colors.primary : '#475569'}
          />
        </TouchableOpacity>

        {/* Date Tag */}
        <View style={styles.dateTag}>
          <Ionicons name="calendar-outline" size={12} color="#FFFFFF" />
          <Text style={styles.dateText}>{event.date_formatted || 'Segera'}</Text>
        </View>
      </View>

      {/* Body info */}
      <View style={styles.body}>
        <Text style={styles.title} numberOfLines={2}>
          {event.title}
        </Text>

        <View style={styles.metaRow}>
          <Ionicons name="location-outline" size={14} color="#64748B" />
          <Text style={styles.locationText} numberOfLines={1}>
            {event.location}
          </Text>
        </View>

        {/* Footer info: Organizer & Price */}
        <View style={styles.footerRow}>
          <View style={styles.organizerInfo}>
            <Ionicons name="shield-checkmark" size={13} color={Colors.primary} />
            <Text style={styles.organizerName} numberOfLines={1}>
              {event.organizer?.name || 'PlanEvent'}
            </Text>
          </View>

          <View style={[styles.priceTag, event.price === 0 ? styles.freePrice : styles.paidPrice]}>
            <Text style={[styles.priceText, event.price === 0 ? styles.freePriceText : styles.paidPriceText]}>
              {event.price_formatted || (event.price === 0 ? 'Gratis' : `Rp ${event.price.toLocaleString('id-ID')}`)}
            </Text>
          </View>
        </View>
      </View>
    </TouchableOpacity>
  );
}

const styles = StyleSheet.create({
  card: {
    backgroundColor: '#FFFFFF',
    borderRadius: 18,
    marginBottom: 16,
    borderWidth: 1,
    borderColor: 'rgba(226, 232, 240, 0.9)',
    overflow: 'hidden',
    shadowColor: '#0F172A',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.05,
    shadowRadius: 10,
    elevation: 2,
  },
  imageContainer: {
    width: '100%',
    height: 160,
    backgroundColor: '#EEF2FF',
    position: 'relative',
  },
  image: {
    width: '100%',
    height: '100%',
  },
  categoryBadge: {
    position: 'absolute',
    top: 12,
    left: 12,
    backgroundColor: 'rgba(15, 23, 42, 0.75)',
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 8,
  },
  categoryText: {
    color: '#FFFFFF',
    fontSize: 11,
    fontWeight: '700',
    textTransform: 'uppercase',
    letterSpacing: 0.5,
  },
  bookmarkButton: {
    position: 'absolute',
    top: 12,
    right: 12,
    width: 34,
    height: 34,
    borderRadius: 17,
    backgroundColor: 'rgba(255, 255, 255, 0.9)',
    alignItems: 'center',
    justifyContent: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.15,
    shadowRadius: 4,
    elevation: 3,
  },
  dateTag: {
    position: 'absolute',
    bottom: 12,
    left: 12,
    backgroundColor: 'rgba(79, 70, 229, 0.9)',
    paddingHorizontal: 9,
    paddingVertical: 4,
    borderRadius: 6,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  dateText: {
    color: '#FFFFFF',
    fontSize: 11,
    fontWeight: '700',
  },
  body: {
    padding: 14,
  },
  title: {
    fontSize: 16,
    fontWeight: '700',
    color: '#0F172A',
    lineHeight: 22,
    marginBottom: 6,
  },
  metaRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    marginBottom: 12,
  },
  locationText: {
    fontSize: 12,
    color: '#64748B',
    flex: 1,
  },
  footerRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingTop: 10,
    borderTopWidth: 1,
    borderTopColor: '#F1F5F9',
  },
  organizerInfo: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    maxWidth: '55%',
  },
  organizerName: {
    fontSize: 12,
    fontWeight: '600',
    color: '#475569',
  },
  priceTag: {
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: 8,
  },
  priceText: {
    fontSize: 12,
    fontWeight: '800',
  },
  freePrice: {
    backgroundColor: '#ECFDF5',
  },
  freePriceText: {
    color: '#059669',
    fontWeight: '800',
    fontSize: 12,
  },
  paidPrice: {
    backgroundColor: '#EEF2FF',
  },
  paidPriceText: {
    color: Colors.primary,
    fontWeight: '800',
    fontSize: 12,
  },
});

