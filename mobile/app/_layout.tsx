import React from 'react';
import { Stack } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { SafeAreaProvider } from 'react-native-safe-area-context';
import { AuthProvider } from '../context/AuthContext';
import { Colors } from '../constants/Colors';

export default function RootLayout() {
  return (
    <SafeAreaProvider>
      <AuthProvider>
        <StatusBar style="dark" />
        <Stack
          screenOptions={{
            headerStyle: { backgroundColor: '#FFFFFF' },
            headerTintColor: Colors.primary,
            headerTitleStyle: { fontWeight: '700' },
            contentStyle: { backgroundColor: '#F8FAFC' },
          }}
        >
          {/* Main Tabs */}
          <Stack.Screen name="(tabs)" options={{ headerShown: false }} />

          {/* Event Detail */}
          <Stack.Screen
            name="event/[id]"
            options={{
              headerShown: true,
              title: 'Detail Event',
              headerBackTitle: 'Kembali',
            }}
          />

          {/* QR Scanner */}
          <Stack.Screen
            name="scanner"
            options={{
              headerShown: false,
              presentation: 'fullScreenModal',
            }}
          />

          {/* Auth */}
          <Stack.Screen
            name="auth/login"
            options={{
              title: 'Akun PlanEvent',
              presentation: 'modal',
            }}
          />
        </Stack>
      </AuthProvider>
    </SafeAreaProvider>
  );
}

