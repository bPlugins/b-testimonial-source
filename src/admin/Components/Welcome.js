/**
 * The shared Welcome page, put together from its Base parts: there is no Pro edition,
 * so it has no plan badge and no upgrade link.
 */
import "../../../../bpl-tools/Admin/Welcome/style.scss";
import Overview from "../../../../bpl-tools/Admin/Welcome/Overview/Base";
import GettingStarted from "../../../../bpl-tools/Admin/Welcome/GettingStarted";
import Changelog from "../../../../bpl-tools/Admin/Welcome/Changelog";
import Info from "../../../../bpl-tools/Admin/Welcome/Info";

const Welcome = (props) => (
  <div className="bPlDashboardWelcome">
    <div className="heroRow">
      <Overview {...props} />
      <GettingStarted {...props.gettingStarted} pages={props.pages} />
    </div>

    <div className="contentRow">
      <Changelog {...props} limit={props.changelogsLimit} loadMoreLabel={props.changelogsReadMoreLabel} />
      <Info {...props} />
    </div>
  </div>
);

export default Welcome;
