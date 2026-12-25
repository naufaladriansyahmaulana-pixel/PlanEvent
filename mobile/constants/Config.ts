import { Platform } from 'react-native';

// Local dev IP: Wi-Fi laptop 192.168.1.9
export const DEV_MACHINE_IP = '192.168.1.9';

export const API_BASE_URL = Platform.select({
  android: `http://${DEV_MACHINE_IP}:8000/api`,
  ios: `http://${DEV_MACHINE_IP}:8000/api`,
  default: 'http://localhost:8000/api',
});
