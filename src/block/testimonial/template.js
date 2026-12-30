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
 * The list shown in the design picker, in the order designs are numbered rather than
 * the order they happen to be defined.
 */
export const TEMPLATE_LIST = [
  { value: "one", label: "Design 1" },
  { value: "two", label: "Design 2" },
  { value: "three", label: "Design 3" },
  { value: "four", label: "Design 4" },
  { value: "five", label: "Design 5" },
  { value: "six", label: "Design 6" },
  { value: "seven", label: "Design 7" },
  { value: "eight", label: "Design 8" },
  { value: "nine", label: "Design 9" },
  { value: "ten", label: "Design 10" },
  { value: "eleven", label: "Design 11" },
  { value: "twelve", label: "Design 12" },
  { value: "thirteen", label: "Design 13" },
  { value: "fourteen", label: "Design 14" },
  { value: "fifteen", label: "Design 15" },
  { value: "sixteen", label: "Design 16" },
  { value: "seventeen", label: "Design 17" },
  { value: "eighteen", label: "Design 18" },
  { value: "nineteen", label: "Design 19" },
  { value: "twenty", label: "Design 20" },
  { value: "twentyone", label: "Design 21" },
];

/**
 * @param {string} template Design key.
 * @return {Object|false} The design, or false when the key is unknown - which is what
 *                        the callers already test for.
 */
export default function Template(template) {
  return TEMPLATES[template] || false;
}
