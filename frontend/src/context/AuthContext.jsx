import { createContext, useContext, useState, useEffect } from "react";

const AuthContext = createContext();

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [company, setCompany] = useState(null);
  const [token, setToken] = useState(null);

  // ✅ Load saved auth + theme on app start
  useEffect(() => {
    const savedToken = localStorage.getItem("token");
    const savedUser = JSON.parse(localStorage.getItem("user"));
    const savedCompany = JSON.parse(localStorage.getItem("company"));

    if (savedToken && savedUser && savedCompany) {
      setToken(savedToken);
      setUser(savedUser);
      setCompany(savedCompany);

      // ✅ Reapply theme colors instantly
      document.documentElement.style.setProperty("--primary", savedCompany.primary_color);
      document.documentElement.style.setProperty("--accent", savedCompany.accent_color || "#ffffff");
    }
  }, []);

  // ✅ Login handler — save everything + apply theme
  const login = (token, user, company) => {
    localStorage.setItem("token", token);
    localStorage.setItem("user", JSON.stringify(user));
    localStorage.setItem("company", JSON.stringify(company));

    setToken(token);
    setUser(user);
    setCompany(company);

    // Apply theme colors
    document.documentElement.style.setProperty("--primary", company.primary_color);
    document.documentElement.style.setProperty("--accent", company.accent_color || "#ffffff");
  };

  // ✅ Logout handler — clear everything
  const logout = () => {
    localStorage.removeItem("token");
    localStorage.removeItem("user");
    localStorage.removeItem("company");

    setToken(null);
    setUser(null);
    setCompany(null);

    // Reset colors
    document.documentElement.style.setProperty("--primary", "#3490dc");
    document.documentElement.style.setProperty("--accent", "#ffcc00");
  };

  return (
    <AuthContext.Provider value={{ user, company, token, login, logout }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  return useContext(AuthContext);
}
