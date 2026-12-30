/**
 * Dashboard shell: the shared bpl-tools header with this plugin's nav inside it.
 */
import Header from "../../../../bpl-tools/Admin/Header/Base";

import { navigation } from "./App";

const Layout = (props) => {
  const { route, children } = props;

  return (
    <div className="bPlDashboard">
      <Header {...props}>
        <nav className="bPlDashboardNav">
          {navigation.map((item) => (
            <a key={item.href} href={`#/${item.href}`} className={`navLink ${route === item.href ? "active" : ""}`}>
              {item.name}
            </a>
          ))}
        </nav>
      </Header>

      <main className="bPlDashboardMain">
        <div className="bPlDashboardContainer">{children}</div>
      </main>
    </div>
  );
};

export default Layout;
