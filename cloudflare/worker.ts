import { Container, getContainer } from "@cloudflare/containers";

export class XLaundryContainer extends Container {
  defaultPort = 8080;
  sleepAfter = "10m";
}

export default {
  async fetch(request: Request, env: { X_LAUNDRY_CONTAINER: DurableObjectNamespace }): Promise<Response> {
    const containerInstance = getContainer(env.X_LAUNDRY_CONTAINER, "primary");
    return containerInstance.fetch(request);
  },
};
