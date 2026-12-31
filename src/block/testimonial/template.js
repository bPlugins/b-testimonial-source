/**
 * Design registry.
 *
 * Every design under ./template ships with its own stylesheet in
 * src/assets/css/template.style.css and its own colour defaults in block.json. Fifteen
 * of them were built but never listed here, so the CSS shipped to every visitor while
 * the designs themselves were unreachable.
 *
 * A design must not be added here until its SaveV1 is a real save: no editor `onChange`
 * handlers, no component it does not import, and a colour entry in block.json for every
 * key it destructures. The block saves static markup, so a design that throws while
 * saving leaves permanently invalid content behind.
 */
import { __, sprintf } from "@wordpress/i18n";
import One from "./template/one";
import Two from "./template/two";
import Three from "./template/three";
import Four from "./template/four";
import Five from "./template/five";
import Six from "./template/six";
import Seven from "./template/seven";
import Eight from "./template/eight";
import Nine from "./template/nine";
import Ten from "./template/ten";
import Eleven from "./template/eleven";
import Twelve from "./template/twelve";
import Thirteen from "./template/thirteen";
import Fourteen from "./template/fourteen";
import Fifteen from "./template/fifteen";
import Sixteen from "./template/sixteen";
import Seventeen from "./template/seventeen";
import Eighteen from "./template/eighteen";
import Nineteen from "./template/nineteen";
import Twenty from "./template/twenty";
import TwentyOne from "./template/twentyone";

export const TEMPLATES = {
  one: One,
  two: Two,
  three: Three,
  four: Four,
  five: Five,
  six: Six,
  seven: Seven,
  eight: Eight,
  nine: Nine,
  ten: Ten,
  eleven: Eleven,
  twelve: Twelve,
  thirteen: Thirteen,
  fourteen: Fourteen,
  fifteen: Fifteen,
  sixteen: Sixteen,
  seventeen: Seventeen,
  eighteen: Eighteen,
  nineteen: Nineteen,
  twenty: Twenty,
  twentyone: TwentyOne,
};

/**
 * The list shown in the design picker. TEMPLATES is in the order the designs are numbered.
 */
export const TEMPLATE_LIST = Object.keys(TEMPLATES).map((value, index) => ({
  value,
  /* translators: %d: number of the design. */
  label: sprintf(__("Design %d", "b-testimonial"), index + 1),
}));

/**
 * @param {string} template Design key.
 * @return {Object|false} The design, or false when the key is unknown - which is what
 *                        the callers already test for.
 */
export default function Template(template) {
  return TEMPLATES[template] || false;
}
