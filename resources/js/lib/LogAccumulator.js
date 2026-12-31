import {reactive, ref} from "vue";
import {useEcho} from "@laravel/echo-vue";

export function LogAccumulator() {

    LogAccumulator.EventLogMessages ??= reactive([]);
    LogAccumulator.EventLogListRef ??= ref(null);

    const process_message = (event, source) => {

        document.dispatchEvent(new CustomEvent("log", {
            detail: {
                timestamp: event.headers.timestamp_str.split(" ")[1],
                hostname: event.headers.hostname,
                service: event.payload.service,
                status: event.payload.status,
                event: event
            }
        }));

        LogAccumulator.EventLogMessages.push({
            timestamp: event.headers.timestamp_str.split(" ")[1],
            hostname: event.headers.hostname,
            service: event.payload.service,
            status: event.payload.status,
        });
        console.log("EventLogMessages count ", LogAccumulator.EventLogMessages.length)
    }

    const backfill = (filter_drone, filter_service) => {

        return LogAccumulator.EventLogMessages.slice(-20);

        let l = LogAccumulator.EventLogMessages.length;
        let c = 0, m, ret = [];
        while (--l && c++ < 20) {
            m = LogAccumulator.EventLogMessages[l];
//            console.log(m);debugger;

            if (filter_drone && m.hostname !== filter_drone) continue;
            if (filter_service && m.service !== filter_service) continue;
            ret.push(m);
        }
        return m;
    }

    const start = function () {

        useEcho("dashboard", ".ServiceStatusUpdateEvent", (event) => {
            process_message(event, "ServiceStatusUpdateEvent");
        });

        console.log("EventStack LogAccumulator started accumulating EventStack event logs");
    }

    return {
        start, backfill,
        EventLogMessages: LogAccumulator.EventLogMessages,
        EventLogListRef: LogAccumulator.EventLogListRef,
    };
}
