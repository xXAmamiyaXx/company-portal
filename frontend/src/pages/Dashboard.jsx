import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext.jsx";
import api from "../api/api.js";
import Sidebar from "../components/Sidebar.jsx";
import Header from "../components/Header.jsx";
import "../styles/theme.css";
import "../styles/Dashboard.css";

export default function DashboardPage() {
  const { logout } = useAuth();
  const [modules, setModules] = useState([]);
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const [selectedModule, setSelectedModule] = useState(null);
  const navigate = useNavigate();

  useEffect(() => {
    api
      .get("/modules")
      .then((res) => setModules(res.data))
      .catch(() => navigate("/"));
  }, []);

  const handleLogout = async () => {
    await api.post("/logout");
    logout();
    navigate("/");
  };

  const toggleSidebar = () => {
    setSidebarOpen((prev) => !prev);
  };

  // 📌 When a module is clicked in Sidebar
  const handleModuleSelect = (moduleName) => {
    setSelectedModule(moduleName);
  };

  return (
    <div className={`dashboard ${sidebarOpen ? "sidebar-open" : ""}`}>
      <Header onLogout={handleLogout} onToggleSidebar={toggleSidebar} />
      <Sidebar
        modules={modules}
        sidebarOpen={sidebarOpen}
        onModuleSelect={handleModuleSelect}
      />

      <main className="main-content">
        <div className="content-placeholder">
          {selectedModule ? (
            <h2 className="module-title">{selectedModule}</h2>
          ) : (
            <p>Welcome to the Dashboard! Select a module from the sidebar.</p>
          )}
        </div>
      </main>
    </div>
  );
}
