import React from 'react';
import { View, Text, StyleSheet, TouchableOpacity, Image } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { Colors } from '../constants/Colors';
import { useAuth } from '../context/AuthContext';

interface HeaderProps {
  title?: string;
  subtitle?: string;
  showRoleSwitcher?: boolean;
}

export function Header({ title, subtitle, showRoleSwitcher = true }: HeaderProps) {
  const { user, role, toggleRole } = useAuth();

  return (
    <View style={styles.container}>
      <View style={styles.topRow}>
        {/* Brand */}
        <View style={styles.brandContainer}>
          <View style={styles.logoBadge}>
            <Ionicons name="calendar" size={18} color="#FFFFFF" />
          </View>
          <View>
            <Text style={styles.brandTitle}>PlanEvent</Text>
            <Text style={styles.brandTagline}>Mobile Experience</Text>
          </View>
        </View>

        {/* Right actions */}
        <View style={styles.actionsContainer}>
          {showRoleSwitcher && (
            <TouchableOpacity 
              style={[
                styles.roleToggle,
                role === 'organizer' ? styles.roleOrganizer : styles.roleParticipant
              ]}
              onPress={toggleRole}
              activeOpacity={0.8}
            >
              <Ionicons 
                name={role === 'organizer' ? 'briefcase' : 'person'} 
                size={12} 
                color={role === 'organizer' ? '#7C3AED' : '#4F46E5'} 
              />
              <Text style={[
                styles.roleToggleText,
                role === 'organizer' ? styles.textOrganizer : styles.textParticipant
              ]}>
                {role === 'organizer' ? 'Organizer' : 'Peserta'}
              </Text>
              <Ionicons name="swap-horizontal" size={11} color="#94A3B8" style={{ marginLeft: 2 }} />
            </TouchableOpacity>
          )}

          <TouchableOpacity style={styles.iconButton} activeOpacity={0.7}>
            <Ionicons name="notifications-outline" size={20} color={Colors.text} />
            <View style={styles.notificationDot} />
          </TouchableOpacity>
        </View>
      </View>

      {/* Optional page greeting / title */}
      {(title || subtitle) && (
        <View style={styles.titleContainer}>
          {subtitle && <Text style={styles.subtitle}>{subtitle}</Text>}
          {title && <Text style={styles.title}>{title}</Text>}
        </View>
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    backgroundColor: '#FFFFFF',
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 14,
    borderBottomWidth: 1,
    borderBottomColor: 'rgba(226, 232, 240, 0.7)',
  },
  topRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  brandContainer: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
  },
  logoBadge: {
    width: 34,
    height: 34,
    borderRadius: 10,
    backgroundColor: Colors.primary,
    alignItems: 'center',
    justifyContent: 'center',
    shadowColor: Colors.primary,
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.3,
    shadowRadius: 6,
    elevation: 4,
  },
  brandTitle: {
    fontSize: 17,
    fontWeight: '800',
    color: '#0F172A',
    letterSpacing: -0.3,
  },
  brandTagline: {
    fontSize: 10,
    fontWeight: '600',
    color: '#64748B',
    marginTop: -2,
  },
  actionsContainer: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  roleToggle: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 5,
    paddingHorizontal: 10,
    borderRadius: 20,
    borderWidth: 1,
    gap: 4,
  },
  roleOrganizer: {
    backgroundColor: '#F5F3FF',
    borderColor: '#DDD6FE',
  },
  roleParticipant: {
    backgroundColor: '#EEF2FF',
    borderColor: '#C7D2FE',
  },
  roleToggleText: {
    fontSize: 11,
    fontWeight: '700',
  },
  textOrganizer: {
    color: '#7C3AED',
  },
  textParticipant: {
    color: '#4F46E5',
  },
  iconButton: {
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: '#F1F5F9',
    alignItems: 'center',
    justifyContent: 'center',
    position: 'relative',
  },
  notificationDot: {
    position: 'absolute',
    top: 7,
    right: 8,
    width: 7,
    height: 7,
    borderRadius: 4,
    backgroundColor: '#EF4444',
    borderWidth: 1.5,
    borderColor: '#FFFFFF',
  },
  titleContainer: {
    marginTop: 14,
  },
  subtitle: {
    fontSize: 12,
    fontWeight: '600',
    color: '#64748B',
    textTransform: 'uppercase',
    letterSpacing: 0.5,
  },
  title: {
    fontSize: 22,
    fontWeight: '800',
    color: '#0F172A',
    marginTop: 2,
    letterSpacing: -0.5,
  },
});

