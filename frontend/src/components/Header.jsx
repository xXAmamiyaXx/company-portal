import { useAuth } from "../context/AuthContext.jsx";

export default function Header({ onLogout, onToggleSidebar }) {
  const { user, company } = useAuth();

  return (
    <header className="header">
      <div className="header-left">
        {/* Hamburger toggle */}
        <button className="menu-btn" onClick={onToggleSidebar}>
          ☰
        </button>
        <img src={company?.logo_url} alt="Alpha Logo" className="logo" width={40} height={40}/>
        <h1>{company?.name || "Company Dashboard"}</h1>
      </div>

      <div className="header-right">
        <span className="welcome">Welcome, {user?.full_name || "User"}</span>
        <button onClick={onLogout} className="logout-btn">
          Logout
        </button>
      </div>
    </header>
  );
}
