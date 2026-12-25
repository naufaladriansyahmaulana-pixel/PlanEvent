import React from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  TouchableOpacity,
  Image,
  Alert,
} from 'react-native';
import { useRouter } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { Colors } from '../../constants/Colors';
import { Header } from '../../components/Header';
import { useAuth } from '../../context/AuthContext';
import { API_BASE_URL } from '../../constants/Config';

export default function ProfileScreen() {
  const router = useRouter();
  const { user, role, toggleRole, logout } = useAuth();

  const handleLogout = () => {
    Alert.alert(
      'Konfirmasi Keluar',
      'Apakah Anda yakin ingin keluar dari akun ini?',
      [
        { text: 'Batal', style: 'cancel' },
        {
          text: 'Keluar',
          style: 'destructive',
          onPress: () => {
            logout();
            router.push('/auth/login');
          },
        },
      ]
    );
  };

  return (
    <View style={styles.container}>
      <Header title="Akun & Preferensi" subtitle="Profil Pengguna" showRoleSwitcher={false} />

      <ScrollView
        style={styles.scrollView}
        contentContainerStyle={styles.contentContainer}
        showsVerticalScrollIndicator={false}
      >
        {/* User Card */}
        <View style={styles.profileCard}>
          <Image
            source={{
              uri: user?.avatar || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200',
            }}
            style={styles.avatar}
          />
          <View style={styles.profileInfo}>
            <View style={styles.nameRow}>
              <Text style={styles.userName}>{user?.name || 'Tamu PlanEvent'}</Text>
              <View
                style={[
                  styles.roleBadge,
                  role === 'organizer' ? styles.roleBadgeOrg : styles.roleBadgeUser,
                ]}
              >
                <Text
                  style={[
                    styles.roleBadgeText,
                    role === 'organizer' ? styles.roleTextOrg : styles.roleTextUser,
                  ]}
                >
                  {role === 'organizer' ? 'Organizer' : 'Peserta'}
                </Text>
              </View>
            </View>
            <Text style={styles.userEmail}>{user?.email || 'guest@planevent.id'}</Text>
            {user?.organization && (
              <Text style={styles.organizationText}>🏢 {user.organization}</Text>
            )}
          </View>
        </View>

        {/* Role Switcher Action Card */}
        <View style={styles.roleSwitchCard}>
          <View style={styles.roleSwitchHeader}>
            <View style={styles.roleIconBg}>
              <Ionicons
                name={role === 'organizer' ? 'briefcase' : 'person'}
                size={22}
                color={role === 'organizer' ? '#7C3AED' : Colors.primary}
              />
            </View>
            <View style={{ flex: 1 }}>
              <Text style={styles.roleSwitchTitle}>
                Mode Saat Ini: {role === 'organizer' ? 'Organizer' : 'Peserta'}
              </Text>
              <Text style={styles.roleSwitchSub}>
                {role === 'organizer'
                  ? 'Akses penuh ke dashboard scanner check-in dan kelola peserta.'
                  : 'Akses penuh untuk jelajah event dan e-tiket digital.'}
              </Text>
            </View>
          </View>

          <TouchableOpacity
            style={[
              styles.toggleBtn,
              role === 'organizer' ? styles.toggleBtnOrg : styles.toggleBtnUser,
            ]}
            onPress={toggleRole}
            activeOpacity={0.8}
          >
            <Ionicons name="swap-horizontal" size={18} color="#FFFFFF" />
            <Text style={styles.toggleBtnText}>
              Ganti ke Mode {role === 'organizer' ? 'Peserta' : 'Organizer'}
            </Text>
          </TouchableOpacity>
        </View>

        {/* Server Status & Configuration */}
        <View style={styles.section}>
          <Text style={styles.sectionHeader}>Koneksi API & Server</Text>
          <View style={styles.menuCard}>
            <View style={styles.menuItem}>
              <View style={[styles.menuIconBg, { backgroundColor: '#ECFDF5' }]}>
                <Ionicons name="server" size={18} color="#059669" />
              </View>
              <View style={{ flex: 1 }}>
                <Text style={styles.menuTitle}>Endpoint Backend</Text>
                <Text style={styles.menuValue} numberOfLines={1}>{API_BASE_URL}</Text>
              </View>
              <View style={styles.statusDot} />
            </View>
            <View style={[styles.menuItem, styles.itemBorder]}>
              <View style={[styles.menuIconBg, { backgroundColor: '#EEF2FF' }]}>
                <Ionicons name="phone-portrait-outline" size={18} color={Colors.primary} />
              </View>
              <View style={{ flex: 1 }}>
                <Text style={styles.menuTitle}>Platform Expo Go</Text>
                <Text style={styles.menuValue}>SDK 52 • React Native 0.76</Text>
              </View>
            </View>
          </View>
        </View>

        {/* General Settings */}
        <View style={styles.section}>
          <Text style={styles.sectionHeader}>Preferensi & Bantuan</Text>
          <View style={styles.menuCard}>
            <TouchableOpacity style={styles.menuItem} activeOpacity={0.7}>
              <View style={[styles.menuIconBg, { backgroundColor: '#F1F5F9' }]}>
                <Ionicons name="notifications-outline" size={18} color="#475569" />
              </View>
              <Text style={[styles.menuTitle, { flex: 1 }]}>Notifikasi Pengingat Event</Text>
              <Ionicons name="chevron-forward" size={18} color="#94A3B8" />
            </TouchableOpacity>

            <TouchableOpacity
              style={[styles.menuItem, styles.itemBorder]}
              activeOpacity={0.7}
              onPress={() => router.push('/(tabs)/ai')}
            >
              <View style={[styles.menuIconBg, { backgroundColor: '#F3E8FF' }]}>
                <Ionicons name="sparkles" size={18} color="#7C3AED" />
              </View>
              <Text style={[styles.menuTitle, { flex: 1 }]}>Pusat Bantuan AI</Text>
              <Ionicons name="chevron-forward" size={18} color="#94A3B8" />
            </TouchableOpacity>

            <TouchableOpacity style={[styles.menuItem, styles.itemBorder]} activeOpacity={0.7}>
              <View style={[styles.menuIconBg, { backgroundColor: '#FEF2F2' }]}>
                <Ionicons name="shield-checkmark-outline" size={18} color="#DC2626" />
              </View>
              <Text style={[styles.menuTitle, { flex: 1 }]}>Kebijakan Privasi</Text>
              <Ionicons name="chevron-forward" size={18} color="#94A3B8" />
            </TouchableOpacity>
          </View>
        </View>

        {/* Logout Button */}
        <TouchableOpacity style={styles.logoutBtn} onPress={handleLogout} activeOpacity={0.8}>
          <Ionicons name="log-out-outline" size={20} color="#DC2626" />
          <Text style={styles.logoutText}>Keluar dari Akun</Text>
        </TouchableOpacity>

        <Text style={styles.footerVersion}>PlanEvent Mobile v1.0.0 (Build 2026)</Text>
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
    paddingBottom: 40,
    paddingTop: 12,
  },
  profileCard: {
    backgroundColor: '#FFFFFF',
    borderRadius: 20,
    padding: 16,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    marginBottom: 16,
    shadowColor: '#0F172A',
    shadowOffset: { width: 0, height: 3 },
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 2,
  },
  avatar: {
    width: 60,
    height: 60,
    borderRadius: 30,
    borderWidth: 2,
    borderColor: Colors.primaryLight,
  },
  profileInfo: {
    flex: 1,
  },
  nameRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    marginBottom: 2,
  },
  userName: {
    fontSize: 16,
    fontWeight: '800',
    color: '#0F172A',
  },
  roleBadge: {
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 12,
  },
  roleBadgeOrg: {
    backgroundColor: '#F3E8FF',
  },
  roleBadgeUser: {
    backgroundColor: '#EEF2FF',
  },
  roleBadgeText: {
    fontSize: 10,
    fontWeight: '700',
  },
  roleTextOrg: {
    color: '#7C3AED',
  },
  roleTextUser: {
    color: '#4F46E5',
  },
  userEmail: {
    fontSize: 12,
    color: '#64748B',
  },
  organizationText: {
    fontSize: 11,
    fontWeight: '600',
    color: '#475569',
    marginTop: 2,
  },
  roleSwitchCard: {
    backgroundColor: '#FFFFFF',
    borderRadius: 20,
    padding: 16,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    marginBottom: 20,
  },
  roleSwitchHeader: {
    flexDirection: 'row',
    gap: 12,
    marginBottom: 14,
  },
  roleIconBg: {
    width: 42,
    height: 42,
    borderRadius: 12,
    backgroundColor: '#F8FAFC',
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
    borderColor: '#E2E8F0',
  },
  roleSwitchTitle: {
    fontSize: 14,
    fontWeight: '700',
    color: '#0F172A',
  },
  roleSwitchSub: {
    fontSize: 12,
    color: '#64748B',
    lineHeight: 16,
    marginTop: 2,
  },
  toggleBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 12,
    borderRadius: 12,
    gap: 8,
  },
  toggleBtnOrg: {
    backgroundColor: '#4F46E5',
  },
  toggleBtnUser: {
    backgroundColor: '#7C3AED',
  },
  toggleBtnText: {
    color: '#FFFFFF',
    fontSize: 13,
    fontWeight: '700',
  },
  section: {
    marginBottom: 20,
  },
  sectionHeader: {
    fontSize: 13,
    fontWeight: '700',
    color: '#64748B',
    textTransform: 'uppercase',
    letterSpacing: 0.5,
    marginBottom: 8,
    marginLeft: 4,
  },
  menuCard: {
    backgroundColor: '#FFFFFF',
    borderRadius: 16,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    overflow: 'hidden',
  },
  menuItem: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 14,
    gap: 12,
  },
  itemBorder: {
    borderTopWidth: 1,
    borderTopColor: '#F1F5F9',
  },
  menuIconBg: {
    width: 34,
    height: 34,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  menuTitle: {
    fontSize: 13,
    fontWeight: '600',
    color: '#1E293B',
  },
  menuValue: {
    fontSize: 11,
    color: '#64748B',
    marginTop: 1,
  },
  statusDot: {
    width: 8,
    height: 8,
    borderRadius: 4,
    backgroundColor: '#10B981',
  },
  logoutBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: '#FEF2F2',
    borderWidth: 1,
    borderColor: '#FEE2E2',
    borderRadius: 14,
    paddingVertical: 14,
    gap: 8,
    marginTop: 8,
    marginBottom: 16,
  },
  logoutText: {
    fontSize: 14,
    fontWeight: '700',
    color: '#DC2626',
  },
  footerVersion: {
    textAlign: 'center',
    fontSize: 11,
    color: '#94A3B8',
  },
});

