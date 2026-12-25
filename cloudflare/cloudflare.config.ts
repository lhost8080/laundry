import { bindings, defineConfig, defineContainer, exports } from "cf/config";
import * as entrypoint from "./worker.ts" with { type: "cf-worker" };

const xLaundryContainer = defineContainer({
  name: "x-laundry-app",
  schedulingPolicy: "durable-object",
  images: {
    base: {
      dockerfile: "../Dockerfile",
    },
  },
});

export default defineConfig({
  worker: {
    name: "laundry",
    entrypoint,
    compatibilityDate: "2026-12-06",
    env: {
      X_LAUNDRY_CONTAINER: bindings.durableObject({
        worker: "laundry",
        exportName: "XLaundryContainer",
      }),
    },
    exports: {
      XLaundryContainer: exports.durableObject({
        storage: "sqlite",
        container: xLaundryContainer,
      }),
    },
  },
  containers: [xLaundryContainer],
});
