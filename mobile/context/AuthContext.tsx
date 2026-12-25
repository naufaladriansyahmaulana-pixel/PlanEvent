import React, { createContext, useContext, useState } from 'react';

export type UserRole = 'participant' | 'organizer';

export interface User {
  id: number;
  name: string;
  email: string;
  role: UserRole;
  avatar?: string;
  organization?: string;
}

interface AuthContextType {
  user: User | null;
  isAuthenticated: boolean;
  role: UserRole;
  login: (email: string, role?: UserRole) => Promise<void>;
  register: (name: string, email: string) => Promise<void>;
  logout: () => void;
  toggleRole: () => void;
  setRole: (role: UserRole) => void;
}

const DEFAULT_USER: User = {
  id: 1,
  name: 'Ghailan Organizer',
  email: 'ghailan@planevent.id',
  role: 'organizer',
  organization: 'PlanEvent Official',
  avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&auto=format&fit=crop&q=80',
};

const AuthContext = createContext<AuthContextType | undefined>(undefined);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<User | null>(DEFAULT_USER);

  const role: UserRole = user?.role || 'participant';

  const login = async (email: string, selectedRole: UserRole = 'organizer') => {
    const namePart = email.split('@')[0];
    const formattedName = namePart.charAt(0).toUpperCase() + namePart.slice(1);
    setUser({
      id: Date.now(),
      name: formattedName || 'Ghailan Organizer',
      email: email,
      role: selectedRole,
      organization: selectedRole === 'organizer' ? 'PlanEvent Organizer' : undefined,
    });
  };

  const register = async (name: string, email: string) => {
    setUser({
      id: Date.now(),
      name,
      email,
      role: 'participant',
    });
  };

  const logout = () => {
    setUser(null);
  };

  const toggleRole = () => {
    if (!user) return;
    const nextRole: UserRole = user.role === 'organizer' ? 'participant' : 'organizer';
    setUser({
      ...user,
      role: nextRole,
    });
  };

  const setRole = (newRole: UserRole) => {
    if (!user) return;
    setUser({
      ...user,
      role: newRole,
    });
  };

  return (
    <AuthContext.Provider
      value={{
        user,
        isAuthenticated: !!user,
        role,
        login,
        register,
        logout,
        toggleRole,
        setRole,
      }}
    >
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth must be used within an AuthProvider');
  }
  return context;
}

