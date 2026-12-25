import { Container, getContainer } from "@cloudflare/containers";

export class XLaundryContainer extends Container {
  defaultPort = 8080;
  sleepAfter = "10m";

  constructor(ctx: DurableObjectState, env: Record<string, unknown>) {
    super(ctx, env);
    const rawContainer = (ctx as unknown as { container?: { start?: (cfg?: Record<string, unknown>) => void; images?: { base?: unknown } } }).container;
    if (rawContainer?.start && rawContainer.images?.base) {
      const origStart = rawContainer.start.bind(rawContainer);
      rawContainer.start = (config: Record<string, unknown> = {}) =>
        origStart({
          image: rawContainer.images!.base,
          ...config,
        });
    }
  }
}

export default {
  async fetch(request: Request, env: { X_LAUNDRY_CONTAINER: DurableObjectNamespace }): Promise<Response> {
    const containerInstance = getContainer(env.X_LAUNDRY_CONTAINER, "primary");
    return containerInstance.fetch(request);
  },
};
