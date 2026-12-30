/**
 * Dashboard router.
 *
 * A ~30-line hash router rather than react-router-dom: the dashboard has three routes,
 * and pulling in a routing library would add more bytes than the whole feature.
 */
import { useEffect, useState } from "react";
import { __ } from "@wordpress/i18n";

// Not through the bpl-tools/Admin barrel, which also loads the pricing screens.
import Settings from "../../../../bpl-tools/Admin/Settings";

import Layout from "./Layout";
import Welcome from "./Welcome";
import { welcomeInfo, settingsInfo } from "../utils/data";

export const navigation = [
  { name: __("Welcome", "b-testimonial"), href: "welcome" },
  { name: __("Settings", "b-testimonial"), href: "settings" },
];

const routeFromHash = () => {
  const route = window.location.hash.replace(/^#\/?/, "").split("?")[0];

  return navigation.some((item) => item.href === route) ? route : "welcome";
};

const App = (props) => {
  const { adminUrl, info } = props;
  const [route, setRoute] = useState(routeFromHash);

  useEffect(() => {
    const onHashChange = () => setRoute(routeFromHash());

    window.addEventListener("hashchange", onHashChange);

    return () => window.removeEventListener("hashchange", onHashChange);
  }, []);

  return (
    <Layout {...props} route={route}>
      {"welcome" === route && <Welcome {...props} {...welcomeInfo(adminUrl)} />}
      {"settings" === route && <Settings {...props} {...settingsInfo(info)} />}
    </Layout>
  );
};

export default App;
