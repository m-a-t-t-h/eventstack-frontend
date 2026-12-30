/** The drive's data: files and folders, the sample content, and helpers with no state. */


export interface FileEntry {
    kind: "file";
    id: string;
    name: string;
    size: number;
    modified: number;
    url?: string;
    origin?: string;
}


export type Entry = FileEntry | FolderEntry | ServiceEntry | EventLogEntry;

export const isFolder = (entry: Entry): entry is FolderEntry => entry.kind === "folder";

// ─── Kinds ──────────────────────────────────────────────────────────────────────

export type Kind =
    | "folder"
    | "testnode"
    | "image"
    | "pdf"
    | "document"
    | "spreadsheet"
    | "presentation"
    | "archive"
    | "code"
    | "text"
    | "audio"
    | "video"
    | "other";

const EXTENSIONS: Record<string, Kind> = {
    jpg:  "image", jpeg: "image", png: "image", gif: "image", webp: "image", heic: "image", svg: "image",
    pdf:  "pdf",
    doc:  "document", docx: "document", pages: "document", rtf: "document",
    xls:  "spreadsheet", xlsx: "spreadsheet", csv: "spreadsheet", numbers: "spreadsheet",
    key:  "presentation", ppt: "presentation", pptx: "presentation",
    zip:  "archive", rar: "archive", "7z": "archive", gz: "archive",
    html: "code", css: "code", js: "code", ts: "code", vue: "code", json: "code",
    md:   "text", txt: "text",
    mp3:  "audio", wav: "audio", m4a: "audio", flac: "audio",
    mp4:  "video", mov: "video", webm: "video"
};

/** What the Kind column says, and the colour of the file's badge. */
export const KINDS: Record<Kind, { label: string; color: string }> = {
    testnode:     {label: "TestNode", color: "#ff00ff"},
    folder:       {label: "Folder", color: "#3b82f6"},
    image:        {label: "Image", color: "#ec4899"},
    pdf:          {label: "PDF document", color: "#ef4444"},
    document:     {label: "Document", color: "#2563eb"},
    spreadsheet:  {label: "Spreadsheet", color: "#16a34a"},
    presentation: {label: "Presentation", color: "#f97316"},
    archive:      {label: "Archive", color: "#a16207"},
    code:         {label: "Source code", color: "#8b5cf6"},
    text:         {label: "Text", color: "#64748b"},
    audio:        {label: "Audio", color: "#e11d48"},
    video:        {label: "Video", color: "#0891b2"},
    other:        {label: "File", color: "#71717a"}
};

export const extension = (name: string): string => (name.includes(".") ? name.split(".").pop()!.toLowerCase() : "");

//export const kindOf = (entry: Entry): Kind => (isFolder(entry) ? 'folder' : (EXTENSIONS[extension(entry.name)] ?? 'other'));
export const kindOf = (entry: Entry): Kind => (isFolder(entry) ? "folder" : (EXTENSIONS[extension(entry.name)] ?? "other"));

// ─── The sample drive ───────────────────────────────────────────────────────────

let lastId = 0;
/** Keys of their own: names repeat (copies, a file in two folders). */
export const newId = (): string => `entry-${++lastId}`;

const HOUR = 3_600_000;
const DAY = 24 * HOUR;
/** A time `days` (and `hours`) before now, so the dates read "Today", "Yesterday"... */
const ago = (days: number, hours = 0) => Date.now() - days * DAY - hours * HOUR;

const file = (name: string, size: number, modified: number): FileEntry => ({
    kind: "file",
    id:   newId(),
    name,
    size,
    modified
});


export interface FolderEntry {
    kind: "folder";
    id: string;
    type: string;
    name: string;
    modified: number;
    children: Entry[];
    origin?: string;
    parent?: string;
}


export const folder = (name: string, type: string, children: Entry[] = [], modified = Date.now()): FolderEntry => ({
    kind: "folder",
    id:   newId(),
    type,
    name,
    modified,
    children
});
export const services = (name: string, children: Entry[] = [], modified = Date.now()): FolderEntry => ({
    kind: "folder",
    id:   newId(),
    type: "services",
    name,
    modified,
    children
});

export interface ServiceEntry {
    kind: "folder";
    id: string;
    type: "service";
    name: string;
    parent_drone: string;
    children: Entry[];
}

export const service = (parent_drone: string, name: string, children: Entry[] = []): ServiceEntry => ({
    kind: "folder",
    id:   newId(),
    type: "service",
    name,
    parent_drone,
    children
});

export interface EventLogEntry {
    kind: "folder";
    id: string;
    type: "eventlog";
    name: "Logs";
    service_name: string;
    parent_drone: string;
    children?: Entry[];
}

export const eventlog = (service_name: string, parent_drone: string): EventLogEntry => ({
    kind:     "folder", // <--- This has to be "folder" otherwise no children are rendered
    id:       newId(),
    type:     "eventlog",
    name:     "Logs",
    service_name,
    parent_drone,
    children: []
});

export const TRASH = "trash";

/** The Trash is a folder outside the tree; what is in it remembers where it came from. */
export const createTrash = (home: FolderEntry): FolderEntry => ({
    ...folder("Trash", "trash", []),
    id: TRASH
});

// ─── The tree ───────────────────────────────────────────────────────────────────

/** The folders from `root` down to the one with this id, or `[]`. */
export const pathTo = (root: FolderEntry, id: string): FolderEntry[] => {
    if (root.id === id) return [root];
    for (const entry of root.children) {
        const path = isFolder(entry) ? pathTo(entry, id) : [];
        if (path.length) return [root, ...path];
    }
    return [];
};

export const sizeOf = (entry: Entry): number =>
    isFolder(entry) ? entry.children.reduce((sum, child) => sum + sizeOf(child), 0) : entry.size;

export const uniqueName = (siblings: Entry[], name: string, self?: Entry): string => {
    const taken = new Set(siblings.filter((entry) => entry !== self).map((entry) => entry.name.toLowerCase()));
    const dot = name.lastIndexOf(".");
    const [base, ext] = dot > 0 ? [name.slice(0, dot), name.slice(dot)] : [name, ""];
    let next = name;
    for (let n = 2; taken.has(next.toLowerCase()); n++) next = `${base} ${n}${ext}`;
    return next;
};

/** A copy with keys of its own, its content too. */
export const copyEntry = (entry: Entry): Entry =>
    isFolder(entry) ? {...entry, id: newId(), children: entry.children.map(copyEntry)} : {...entry, id: newId()};

/** The same tree in new objects, keys kept: what Undo goes back to. */
export const snapshot = <T extends Entry>(entry: T): T =>
    (isFolder(entry) ? {...entry, children: entry.children.map(snapshot)} : {...entry}) as T;

// ─── Words ──────────────────────────────────────────────────────────────────────

export const items = (count: number): string => (count === 1 ? "1 item" : `${count} items`);

/** "cv.pdf", or "3 items". */
export const describe = (entries: Entry[]): string => (entries.length === 1 ? `“${entries[0]!.name}”` : items(entries.length));

export const formatSize = (bytes: number): string => {
    if (bytes >= 1e9) return `${(bytes / 1e9).toFixed(1)} GB`;
    if (bytes >= 1e6) return `${(bytes / 1e6).toFixed(1)} MB`;
    if (bytes >= 1e3) return `${Math.round(bytes / 1e3)} KB`;
    return `${bytes} bytes`;
};

const time = new Intl.DateTimeFormat("en-US", {hour: "numeric", minute: "2-digit"});
const date = new Intl.DateTimeFormat("en-US", {month: "short", day: "numeric", year: "numeric"});

/** "Today at 9:41 AM", "Yesterday at 6:02 PM", "Mar 3, 2026". */
export const formatDate = (timestamp: number): string => {
    const days = Math.round((new Date().setHours(0, 0, 0, 0) - new Date(timestamp).setHours(0, 0, 0, 0)) / DAY);
    if (days === 0) return `Today at ${time.format(timestamp)}`;
    if (days === 1) return `Yesterday at ${time.format(timestamp)}`;
    return date.format(timestamp);
};

export const createHome = (): FolderEntry =>
    folder("EventStack", "folder", [

        folder("System", "folder", [
            eventlog("", ""),
            folder("Drones", "drones", [
                folder("elfin", "drone", [
                    services("Services", [
                        service("", "supervisor", [eventlog("supervisor", "elfin")]),
                        service("", "heartbeat", [eventlog("heartbeat", "")]),
                        service("", "queuerunner-main", [eventlog("queuerunner-main", "")]),
                        service("", "service-status-updates", [eventlog("service-status-updates", "")]),
                        service("", "websockets-bridge", [eventlog("websockets-bridge", "")])
                    ]),
                    eventlog("", "elfin")
                ]),

                folder("athena", "drone", [
                    services("Services", [
                        service("athena", "supervisor", [eventlog("supervisor", "athena")])
                    ]),
                    eventlog("", "athena")
                ]),

                folder("worker-11", "drone", [
                    services("Services", [
                        service("worker-11", "supervisor", [eventlog("supervisor", "worker-11")])
                    ]),
                    eventlog("", "worker-11")
                ]),

                folder("worker-12", "drone", [
                    services("Services", [
                        service("worker-11", "supervisor", [eventlog("supervisor", "worker-12")])
                    ]),
                    eventlog("", "worker-12")
                ]),

                folder("worker-13", "drone", [
                    services("Services", [
                        service("worker-11", "supervisor", [eventlog("supervisor", "worker-13")])
                    ]),
                    eventlog("", "worker-13")
                ])


            ]),
            services("Services", [
                service("", "heartbeat", [eventlog("heartbeat", "")]),
                service("", "queuerunner-main", [eventlog("queuerunner-main", "")]),
                service("", "service-status-updates", [eventlog("service-status-updates", "")]),
                service("", "supervisor", [eventlog("supervisor", "")]),
                service("", "websockets-bridge", [eventlog("websockets-bridge", "")])
            ]),
        ]),

        folder("Instances", "instances", [folder("instance1", "folder"), folder("instance2", "folder")]),
        folder("Buckets", "buckets", [folder("bucket1", "folder"), folder("bucket2", "folder")]),
        folder("Deployments", "folder", []),
    ]);
