import {reactive} from "vue";

export const refsByName = Object.create(null)
export function setRef(name, element) {
    console.log("setRef(%s)", name);
    if (element) {
        refsByName[name] ={el:element, pulse: 'Y'};
    }
}
